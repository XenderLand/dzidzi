
let carts = document.querySelectorAll('.cart-btn');


let products = [
    {
        name: "Banku and Tilapia",
        tag: "banku",
        price: 40,
        inCart: 0
    },
    {
        name: "Beans with Fried Plantain",
        tag: "beansplantain",
        price: 20,
        inCart: 0
    },
    {
        name: "Kenkey with Fried Fish",
        tag: "KenkeyPepper",
        price: 45,
        inCart: 0
    },
    {
        name: "Plantain with Kontomire",
        tag: "plantain",
        price: 35,
        inCart: 0
    },
    {
        name: "Teasty Coffee And Cookies",
        tag: "Coffee",
        price: 20,
        inCart: 0
    },
      {
        name: "Pizza",
        tag: "pizza",
        price: 110,
        inCart: 0
    },
    {
        name: "Roasted Checken",
        tag: "Checken",
        price: 136,
        inCart: 0
    },
    {
        name: "Tilapia",
        tag: "tilapia",
        price: 60,
        inCart: 0
    },
    {
        name: "Ga Kenkey",
        tag: "kenkey",
        price: 30,
        inCart: 0
    },
];


for (let i=0; i < carts.length; i++) {
  carts[i].addEventListener('click', () => {
            cartNumbers(products[i]);
            totalCost(products[i]);
  })
}
function onLoadCartNumbers(){
    let productNumbers = localStorage.getItem('cartNumbers');

    if(productNumbers){
        document.querySelector('header .icons i span').textContent = productNumbers;
    }
}

function cartNumbers(product){
    let productNumbers = localStorage.getItem('cartNumbers');

    productNumbers = parseInt(productNumbers);

    if(productNumbers){
        localStorage.setItem('cartNumbers', productNumbers + 1);
        document.querySelector('header .icons i span').textContent = productNumbers + 1;

    } else  { 
        localStorage.setItem('cartNumbers', 1);
        document.querySelector('header .icons i span').textContent = 1;
    }
    setItems(product)

}
    function setItems(product){
        let cartItems = localStorage.getItem('productsInCart');
        cartItems = JSON.parse(cartItems);

        if(cartItems != null) {

            if(cartItems[product.tag] == undefined) {
                cartItems = { 
                    ...cartItems, 
                    [product.tag]: product
                }
            }
            cartItems[product.tag].inCart += 1;
        } else { 
            product.inCart = 1;
            cartItems = {
                [product.tag]: product
            }

        }

        localStorage.setItem("productsInCart", JSON.stringify
        (cartItems));
      
     
    }
        function totalCost(product){
            let cartCost = localStorage.getItem('totalCost');

            console.log("My cartCost is", cartCost);
            console.log(typeof cartCost);

            if(cartCost != null){
                cartCost = parseInt(cartCost);
                localStorage.setItem('totalCost', cartCost + product.price);

            } else{
                localStorage.setItem('totalCost', product.price);
            }
        }

        function displayCart(){
            let cartItems = localStorage.getItem('productsInCart');
            cartItems = JSON.parse(cartItems);
            let productContainer = document.querySelector
            (".products");
            let cartCost = localStorage.getItem('totalCost');

            console.log(cartItems);

             if(cartItems && productContainer){
                productContainer.innerHTML = '';
                Object.values(cartItems).map(item => {
                    productContainer.innerHTML += ` 
                    <div class="product"> 
                        <ion-icon name="close-circle"></ion-icon>
                        <img src="./Food Pictures/${item.tag}.jpg" width="160" height="110">
                        <span>${item.name}</span>
                     
                        <div class="price">Gh$${item.price}.00</div>
                       
                    <div class="quantity">
                        <ion-icon class="decrease" 
                        name="arrow-back-circle"></ion-icon>
                        <span>${item.inCart}</span>
                        <ion-icon class="increase" 
                        name="arrow-forward-circle"></ion-icon>
                       
                    </div>
                    <div class="total">
                          Gh$${item.inCart * item.price}.00
                    </div>
                    </div>
                    
                    
                  
                    `
                });

                productContainer.innerHTML += `
                    <div class="basketTotalContainer">
                        
                        <a href="config/checkout.php"> 
                        <div class="btn">Proceed Gh$${cartCost}.00 
                        </div> </a>
                        
                        
                        
                    </div> 
                `;


            }


        }


    onLoadCartNumbers();
    displayCart();
