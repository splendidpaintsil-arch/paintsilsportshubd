const products = {

1:{
name:"Barcelona Home Kit",
price:"GHS 150",
image:"imgs/barcelona.jpg",
},

2:{
name:"Ghana cap",
price:"GHS 100",
image:"imgs/yup.jpeg",
},

3:{
name:"Original Retro Jersey",
price:"GHS 130",
image:"imgs/heydude.jpeg",
},


4:{
name:"Original Soccer Shoes",
price:"GHS 370",
image:"imgs/shoe 3.equip.jpg" ,
},



5:{
name:"Portugal Black Kit",
price:"GHS 130",
image:"imgs/por.jpeg",
},



6:{
name:"Original Gloves",
price:"GHS 70",
image:"imgs/gloves.equip.jpg",
},


7:{
name:"Soccer Boots",
price:"GHS 350",
image:"imgs/shoe 5.euip.jpg",
},



8:{
name:"Inter Miami For Kids",
price:"GHS 100",
image:"imgs/kids 8.jpeg" ,
},



9:{
name:"Back Holder",
price:"GHS 130",
image:"imgs/bk.equip.jpg",
},



10:{
name:"Real Madrid Away Kit",
price:"GHS 150",
image:"imgs/rwy.jpeg",
},



11:{
name:"Ghana Jersey",
price:"GHS 150",
image:"imgs/gh.jpeg",
},



12:{
name:"Madrid Jersey",
price:"GHS 200",
image:"imgs/fl3.jpeg",
},

13:{
name:"Authentic Barcelona Jersey",
price:"GHS 200",
image:"imgs/fl5.jpeg",
},

14:{
name:"Retro Celtic Jersey",
price:"GHS 150",
image:"imgs/fl2.jpeg",
},

15:{
name:"Original Ghana Jersey",
price:"GHS 150",
image:"imgs/gh2.jpeg",
},





};

const params = new URLSearchParams(window.location.search);

const id = params.get("id");

const product = products[id];

document.getElementById("product-name").textContent = product.name;

document.getElementById("product-price").textContent = product.price;

document.getElementById("product-img").src = product.image;
