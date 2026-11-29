document.addEventListener("DOMContentLoaded", function () {
  const studentForm = document.getElementById("studentForm");

  if (studentForm) {
    studentForm.addEventListener("submit", function (event) {
      const name = document.getElementById("name");
      const email = document.getElementById("email");

      let valid = true;

      if (name.value.trim() === "") {
        alert("Name is required.");
        name.focus();
        valid = false;
      }

      const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;

      if (valid && !emailPattern.test(email.value.trim())) {
        alert("Please enter a valid email address.");
        email.focus();
        valid = false;
      }

      if (!valid) {
        event.preventDefault();
      }
    });
  }

  const taskForm = document.getElementById("taskForm");

  if (taskForm) {
    taskForm.addEventListener("submit", function (event) {
      const title = document.getElementById("title");
      const dueDate = document.getElementById("due_date");

      let valid = true;

      if (title.value.trim().length < 5) {
        alert("Task title must contain at least 5 characters.");
        title.focus();
        valid = false;
      }

      if (valid && dueDate.value !== "") {
        const today = new Date();
        today.setHours(0, 0, 0, 0);

        const selectedDate = new Date(dueDate.value);
        selectedDate.setHours(0, 0, 0, 0);

        if (selectedDate < today) {
          alert("Due date cannot be in the past.");
          dueDate.focus();
          valid = false;
        }
      }

      if (!valid) {
        event.preventDefault();
      }
    });
  }
});
