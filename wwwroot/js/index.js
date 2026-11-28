// Home page: the download menu. A single "Download" button reveals the targets (rendered by the
// page from the "downloads" setting); nothing downloads on its own, every entry is an explicit pick.
const downloadMenu = document.getElementById('dlCWrap');
if (downloadMenu) {
    document.getElementById('dlCTrigger').addEventListener('click', e => {
        e.stopPropagation();
        downloadMenu.classList.toggle('open');
    });

    // A click anywhere else closes it.
    document.addEventListener('click', () => downloadMenu.classList.remove('open'));
}
