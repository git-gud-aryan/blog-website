// SEARCH
document.getElementById("search").addEventListener("keyup", function () {
  let value = this.value.toLowerCase();
  let cards = document.querySelectorAll(".card");

  cards.forEach(card => {
    let text = card.innerText.toLowerCase();
    card.style.display = text.includes(value) ? "block" : "none";
  });
});

// CATEGORY FILTER
function filterCategory(category) {
  let cards = document.querySelectorAll(".card");

  cards.forEach(card => {
    if (category === "All") {
      card.style.display = "block";
    } else {
      let cat = card.getAttribute("data-category");
      card.style.display = cat === category ? "block" : "none";
    }
  });
}