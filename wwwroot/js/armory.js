// Armory page: tooltips of the equipped items. The page (character, class picture, items) is
// rendered by the server; the character data for the tooltips is in the #armoryData block.

// Custom, themed item tooltip (replaces the native browser title tooltip). The lines are built
// like the game client's tooltip by item-tooltip.js; the shown character is kept for it.
const itemTooltip = document.getElementById('itemTooltip');
const armoryData = document.getElementById('armoryData');
// Set once the item data of the tooltips is loaded; until then hovering shows nothing.
let shownCharacter = null;

function buildTooltip(item) {
    const tip = window.ItemTooltip.build(item, shownCharacter);
    const head = `<div class="tip-head tip-${escapeHtml(tip.titleKind)}">${escapeHtml(tip.title)}</div>`;
    const lines = tip.lines.map(l => l.kind === 'gap'
        ? '<div class="tip-gap"></div>'
        : `<div class="tip-line tip-${escapeHtml(l.kind)}">${escapeHtml(l.text)}</div>`).join('');
    return head + lines;
}

function moveTooltip(e) {
    const pad = 16;
    const rect = itemTooltip.getBoundingClientRect();
    let x = e.clientX + pad;
    let y = e.clientY + pad;
    if (x + rect.width > window.innerWidth - 8) x = e.clientX - rect.width - pad;
    if (y + rect.height > window.innerHeight - 8) y = window.innerHeight - rect.height - 8;
    itemTooltip.style.left = Math.max(8, x) + 'px';
    itemTooltip.style.top = Math.max(8, y) + 'px';
}

document.addEventListener('mouseover', e => {
    const slot = e.target.closest?.('.armory-slot.filled');
    const item = slot && shownCharacter ? shownCharacter.items[Number(slot.dataset.index)] : null;
    if (!item) return;
    itemTooltip.innerHTML = buildTooltip(item);
    itemTooltip.style.display = 'block';
    moveTooltip(e);
});
document.addEventListener('mousemove', e => {
    if (itemTooltip.style.display === 'block' && e.target.closest?.('.armory-slot.filled')) moveTooltip(e);
});
document.addEventListener('mouseout', e => {
    if (e.target.closest?.('.armory-slot.filled')) itemTooltip.style.display = 'none';
});

// Pictures missing on the server are marked from here, not with an inline onerror: the
// Content-Security-Policy of the site blocks inline handlers.
document.querySelectorAll('#armoryEquip img').forEach(img => {
    if (img.complete && img.naturalWidth === 0) img.classList.add('img-missing');
    img.addEventListener('error', () => img.classList.add('img-missing'));
});

if (armoryData) {
    const character = JSON.parse(armoryData.textContent);
    window.ItemTooltip.load().then(() => { shownCharacter = character; });
}
