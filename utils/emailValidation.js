function emailValidation() {
  const email = document.getElementById("emailBox").value.trim();
  const errMsg = document.getElementById("errMsg");
  const emailRegex = /^[a-zA-Z0-9._%+-]+@[a-zA-Z0-9.-]+\.[a-zA-Z]{2,}$/;

  if (email === "") {
    errMsg.textContent = "Invalid submission. No email Provided";
    return false;
  }

  if (!emailRegex.test(email)) {
    errMsg.textContent = "Invalid email provided";
    return false;
  }
}
