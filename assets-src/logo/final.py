import json, subprocess
g = json.loads(subprocess.check_output(['python3','glyphs.py','SA','760','80']))
cap = g['asc']; gw = g['width']
s = 196 / cap
text = f'<path transform="translate({214 - gw*s/2:.2f} {272 + 98:.2f}) scale({s:.4f})" d="{g["d"]}" fill="#ffffff"/>'
star = 'M0 -1 C0.12 -0.12 0.12 -0.12 1 0 C0.12 0.12 0.12 0.12 0 1 C-0.12 0.12 -0.12 0.12 -1 0 C-0.12 -0.12 -0.12 -0.12 0 -1Z'
top, bot = 166, 386
defs = '<defs><linearGradient id="wand" x1="0" y1="1" x2="1" y2="0"><stop offset="0" stop-color="#ff4f9a"/><stop offset="1" stop-color="#ffd1e6"/></linearGradient></defs>'
wand = (f'<path d="M370 {bot-2} Q379 {bot+12} 388 {bot+2} L433 {top+20} Q426 {top+4} 418 {top+12} Z" fill="url(#wand)"/>'
        f'<path transform="translate(428 {top-14}) scale(54)" d="{star}" fill="#ffffff"/>'
        f'<circle cx="462" cy="{top+40}" r="7" fill="#ffffff" opacity=".85"/><circle cx="452" cy="{top-58}" r="5" fill="#ffc2dd"/>')
mark = text + wand
square = f'<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512">{defs}<rect x="16" y="16" width="480" height="480" rx="128" fill="#6a35e8"/>{mark}</svg>'
full = f'<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512">{defs}<rect width="512" height="512" fill="#6a35e8"/><g transform="translate(256 262) scale(0.74) translate(-268 -262)">{mark}</g></svg>'
mark_only = f'<svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 512 512">{defs}{mark}</svg>'
open('logo.svg','w').write(square); open('logo-whatsapp.svg','w').write(full)
