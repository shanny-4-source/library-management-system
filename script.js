// Set today's date
const dateElement = document.getElementById("date");

const today = new Date();
dateElement.innerHTML = "Today's Date: " + today.toDateString();

// Example: dynamic update (optional)
function updateStats() {
  document.getElementById("books").innerText = 14;
  document.getElementById("members").innerText = 3;
  document.getElementById("borrowed").innerText = 2;
  document.getElementById("overdue").innerText = 1;
}

updateStats();

function openMenu(){
document.getElementById("sideMenu").style.left = "0";
}

function closeMenu(){
document.getElementById("sideMenu").style.left = "-300px";
}

const searchInput = document.getElementById("search");
const table = document.getElementById("bookTable");

searchInput.addEventListener("keyup", function () {
  let filter = searchInput.value.toLowerCase();
  let rows = table.getElementsByTagName("tr");

  for (let i = 0; i < rows.length; i++) {
    let text = rows[i].innerText.toLowerCase();
    rows[i].style.display = text.includes(filter) ? "" : "none";
  }
});

function openModal() {
  document.getElementById("bookModal").style.display = "block";
}

function closeModal() {
  document.getElementById("bookModal").style.display = "none";
}

/* Close when clicking outside */
window.onclick = function(e) {
  let modal = document.getElementById("bookModal");
  if (e.target == modal) {
    modal.style.display = "none";
  }
}

/* SEARCH */

document.getElementById("search").addEventListener("keyup", function() {
  let value = this.value.toLowerCase();
  let rows = document.querySelectorAll("#memberTable tr");

  rows.forEach(row => {
    let text = row.innerText.toLowerCase();
    row.style.display = text.includes(value) ? "" : "none";
  });
});

function openModal() {
  document.getElementById("memberModal").style.display = "block";
}

function closeModal() {
  document.getElementById("memberModal").style.display = "none";
}

function openModal() {
  document.getElementById("issueModal").style.display = "block";
}

function closeModal() {
  document.getElementById("issueModal").style.display = "none";
}

function openModal(id) {
  document.getElementById(id).style.display = "block";
}

function closeModal(id) {
  document.getElementById(id).style.display = "none";
}
