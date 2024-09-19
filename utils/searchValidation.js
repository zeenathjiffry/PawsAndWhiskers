function searchValidation() {
    const search = document.getElementById('searchBox').value.trim();

    if (search === '') {
        return false;
    } else {
        return true;
    }

}