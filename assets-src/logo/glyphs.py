import sys, json
from fontTools.ttLib import TTFont
from fontTools.pens.svgPathPen import SVGPathPen
from fontTools.pens.transformPen import TransformPen
from fontTools.varLib.instancer import instantiateVariableFont
f = TTFont('../../public/assets/fonts/bricolage-grotesque.woff2')
inst = instantiateVariableFont(f, {'wght': float(sys.argv[2]), 'wdth': float(sys.argv[3])})
gs = inst.getGlyphSet(); cmap = inst.getBestCmap(); upm = inst['head'].unitsPerEm
text = sys.argv[1]; x = 0; parts = []
for ch in text:
    g = cmap[ord(ch)]; pen = SVGPathPen(gs)
    tp = TransformPen(pen, (1, 0, 0, -1, x, 0)); gs[g].draw(tp)
    parts.append(pen.getCommands()); x += gs[g].width
print(json.dumps({'d': ' '.join(parts), 'width': x, 'upm': upm, 'asc': inst['OS/2'].sCapHeight}))
