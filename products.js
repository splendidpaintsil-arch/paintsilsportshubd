const params = new URLSearchParams(window.location.search);
const id = params.get("id");
const container = document.getElementById("product-container");

if (container) {
  const product = products.find(p => p.id == id);

  container.innerHTML = `
    <img src="${product.image}">
    <div>
      <h2>${product.name}</h2>
      <p>${product.description}</p>
      <h3>GHC ${product.price}</h3>
      <button onclick="addToCart(${product.id})" class="btn">Add to Cart</button>
    </div>
  `;
}