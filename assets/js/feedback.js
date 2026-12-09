const feedbackText = document.getElementById("feedback_text");
const charCount = document.getElementById("charCount");

if (feedbackText && charCount) {
    function updateCharCount() {
        const length = feedbackText.value.length;
        charCount.textContent = `${length} / 1000`;
    }

    feedbackText.addEventListener("input", updateCharCount);
    updateCharCount();
}

const sidebar = document.getElementById("sidebar");
const openSidebar = document.getElementById("openSidebar");
const closeSidebar = document.getElementById("closeSidebar");
const sidebarOverlay = document.getElementById("sidebarOverlay");

function openMobileSidebar() {
    if (sidebar) sidebar.classList.add("show");
    if (sidebarOverlay) sidebarOverlay.classList.add("show");
}

function closeMobileSidebar() {
    if (sidebar) sidebar.classList.remove("show");
    if (sidebarOverlay) sidebarOverlay.classList.remove("show");
}

if (openSidebar) {
    openSidebar.addEventListener("click", openMobileSidebar);
}

if (closeSidebar) {
    closeSidebar.addEventListener("click", closeMobileSidebar);
}

if (sidebarOverlay) {
    sidebarOverlay.addEventListener("click", closeMobileSidebar);
}
