function validateForm() {
  const name = document.getElementById('name').value.trim();
  const estAge = document.getElementById('estAge').value.trim();
  const genderValues = document.getElementsByName('gender');
  const description = document.getElementById('description').value.trim();
  const rescuedDate = document.getElementById('rescuedDate').value.trim();
  const adoptedValues = document.getElementsByName('adopted');
  const underTreatmentValues = document.getElementsByName('underTreatment');
  const deceasedValues = document.getElementsByName('deceased');
  const image = document.getElementById('image').value.trim();

  const errMsg = document.getElementById("errMsg");
  let isValid = true;

  if (!name) {
    errMsg.textContent = 'Missing form data. Invalid submission';
    isValid = false;
  }

  if (name.length > 40) {
    errMsg.textContent = "Name too long (max 40 characters)"
    isValid = false;
  }

  if (!estAge || isNaN(estAge)) {
    errMsg.textContent = 'Missing form data. Invalid submission';
    isValid = false;
  }

  let genderSelected = false;
  for (let i = 0; i < genderValues.length; i++) {
    if (genderValues[i].checked) {
      genderSelected = true;
      break;
    }
  }
  if (!genderSelected) {
    errMsg.textContent = 'Missing form data. Invalid submission';
    isValid = false;
  }

  if (!description) {
    errMsg.textContent = 'Missing form data. Invalid submission';
    isValid = false;
  }

  if (description.length > 350) {
    errMsg.textContent = 'Description too long (max 350 characters)'
    isValid = false;
  }

  if (!rescuedDate) {
    errMsg.textContent = 'Missing form data. Invalid submission';
    isValid = false;
  }

  const today = new Date();
  const selectedDate = new Date(rescuedDate);
  today.setHours(0, 0, 0, 0);
  selectedDate.setHours(0, 0, 0, 0);
  if (selectedDate > today) {
    errMsg.textContent = 'Invalid rescued date';
    isValid = false;
  }

  let adoptedSelected = false;
  for (let i = 0; i < adoptedValues.length; i++) {
    if (adoptedValues[i].checked) {
      adoptedSelected = true;
      break;
    }
  }
  if (!adoptedSelected) {
    errMsg.textContent = 'Missing form data. Invalid submission';
    isValid = false;
  }

  let underTreatmentSelected = false;
  for (let i = 0; i < underTreatmentValues.length; i++) {
    if (underTreatmentValues[i].checked) {
      underTreatmentSelected = true;
      break;
    }
  }
  if (!underTreatmentSelected) {
    errMsg.textContent = 'Missing form data. Invalid submission';
    isValid = false;
  }

  let deceasedSelected = false;
  for (let i = 0; i < deceasedValues.length; i++) {
    if (deceasedValues[i].checked) {
      deceasedSelected = true;
      break;
    }
  }
  if (!deceasedSelected) {
    errMsg.textContent = 'Missing form data. Invalid submission';
    isValid = false;
  }

  if (!image) {
    errMsg.textContent = 'Missing form data. Invalid submission';
    isValid = false;
  }

  if (image.size > 3072) {
    console.log(image.size);
    errMsg.textContent = 'Image size too big (max size 3MB)'
    isValid = false;
  }

  return isValid;
}
