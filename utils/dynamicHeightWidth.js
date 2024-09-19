const mainContainer = document.getElementById('mainContainer');
const pageHeight = Number(document.body.scrollHeight);
const navigationBarContainer = document.getElementById('navigationBarContainer');
const viewportHeight = 708;

if (pageHeight <= viewportHeight) {
    mainContainer.style.height = `${viewportHeight}px`;
} else {
    mainContainer.style.height = `${pageHeight}px`;
    mainContainer.style.width = 'calc(100vw - 6vh)';
    navigationBarContainer.style.width = 'calc(100vw - 16vh)';
}