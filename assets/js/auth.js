const root = document.getElementById("root");

root.className = "auth";

const form = document.createElement("form");

const heading = document.createElement("h1");
const paragraph = document.createElement("p");

const emailField = document.createElement("div");
const emailLabel = document.createElement("label");
const emailInput = document.createElement("input");

const passwordField = document.createElement("div");
const passwordLabel = document.createElement("label");
const passwordInput = document.createElement("input");

const signInButton = document.createElement("button");
const demo = document.createElement("div");

form.className = "card";
form.action = "pages/dashboard.html";

heading.textContent = "Welcome back";

paragraph.className = "hint";
paragraph.textContent = "Sign in to continue to your workspace.";

emailField.className = "field";

emailLabel.textContent = "Email";

emailInput.name = "email";
emailInput.type = "email";
emailInput.placeholder = "admin@example.com";
emailInput.value = "admin@example.com";
emailInput.required = true;

passwordField.className = "field";

passwordLabel.textContent = "Password";

passwordInput.name = "password";
passwordInput.type = "password";
passwordInput.placeholder = "admin123";
passwordInput.value = "admin123";
passwordInput.required = true;

signInButton.className = "btn primary block";
signInButton.type = "submit";
signInButton.textContent = "Sign In";

demo.className = "demo";
demo.textContent = "Demo: admin@example.com / admin123";

emailField.append(emailLabel, emailInput);

passwordField.append(passwordLabel, passwordInput);

form.append(heading, paragraph, emailField, passwordField, signInButton, demo);

root.append(form);
