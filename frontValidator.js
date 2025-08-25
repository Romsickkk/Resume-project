const userName = document.getElementById("name");
const email = document.getElementById("email");

const input = document.getElementById("cv");
const submitButton = document.getElementById("submit");

function inputHandler() {
  const file = input.files[0];
  console.log();

  if (file) {
    const fileValidate = file.name.slice(-3);
    if (
      fileValidate === "pdf" &&
      userName.value.length > 0 &&
      email.value.length > 0
    ) {
      submitButton.disabled = false;
    } else {
      submitButton.disabled = true;
    }
  }
}

input.addEventListener("change", inputHandler);

userName.addEventListener("input", inputHandler);
email.addEventListener("input", inputHandler);
