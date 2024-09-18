function authFormValidation() {
    const username = document.getElementById('username').value.trim();
    const password = document.getElementById('password').value.trim();
    const errMsg = document.getElementById('errMsg');

    var isValid = false;
    errMsg.textContent = '';

    if (!username || !password) {
        errMsg.textContent = 'Invalid Login, please try again';
    } else {
        isValid = true;
    }

    return isValid;
}