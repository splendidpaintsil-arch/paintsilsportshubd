const container = document.getElementById("products");

if (container) {
  products.forEach(product => {
    container.innerHTML += `
      <div class="card">
        <img src="${product.image}">
        <h3>${product.name}</h3>
        <p>GHC ${product.price}</p>
        <a href="product.html?id=${product.id}" class="btn">View</a>
      </div>
    `;
  });
}