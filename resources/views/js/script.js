document.addEventListener('DOMContentLoaded', function () {

    function getCart() {
        return JSON.parse(localStorage.getItem('foodCart')) || [];
    }

    function saveCart(cart) {
        localStorage.setItem('foodCart', JSON.stringify(cart));
        updateCartCount();
    }

    function updateCartCount() {
        let cart = getCart();
        let count = 0;

        cart.forEach(function (item) {
            count += Number(item.quantity);
        });

        let badge = document.getElementById('cart-count');

        if (badge) {
            badge.textContent = count;
        }
    }

    function calculateTotal(cart) {
        return cart.reduce(function (total, item) {
            return total + Number(item.price) * Number(item.quantity);
        }, 0);
    }

    function addItemToCart(id, name, price, image, quantity) {
        let cart = getCart();

        let existing = cart.find(function (item) {
            return String(item.id) === String(id);
        });

        if (existing) {
            existing.quantity += quantity;
        } else {
            cart.push({
                id: id,
                name: name,
                price: price,
                image: image,
                quantity: quantity
            });
        }

        saveCart(cart);
    }

    updateCartCount();

    document.querySelectorAll('.add-cart').forEach(function (button) {
        button.addEventListener('click', function () {
            let id = this.dataset.id;
            let name = this.dataset.name;
            let price = Number(this.dataset.price);
            let image = this.dataset.image;

            let quantityInput = document.getElementById('quantity-' + id);
            let quantity = quantityInput ? Number(quantityInput.value) : 1;

            if (!Number.isInteger(quantity) || quantity < 1 || quantity > 20) {
                alert('Enter quantity between 1 and 20.');
                return;
            }

            addItemToCart(id, name, price, image, quantity);

            let originalText = this.textContent;
            this.textContent = '✓ Added to Cart';
            this.classList.add('added');

            let currentButton = this;

            setTimeout(function () {
                currentButton.textContent = originalText;
                currentButton.classList.remove('added');
            }, 1200);
        });
    });

    document.querySelectorAll('.order-now').forEach(function (button) {
        button.addEventListener('click', function () {
            let id = this.dataset.id;
            let name = this.dataset.name;
            let price = Number(this.dataset.price);
            let image = this.dataset.image;

            let quantityInput = document.getElementById('quantity-' + id);
            let quantity = quantityInput ? Number(quantityInput.value) : 1;

            if (!Number.isInteger(quantity) || quantity < 1 || quantity > 20) {
                alert('Enter quantity between 1 and 20.');
                return;
            }

            addItemToCart(id, name, price, image, quantity);

            window.location.href = '/cart';
        });
    });

    function displayCart() {
        let cart = getCart();
        let container = document.getElementById('cart-items');
        let summary = document.getElementById('cart-summary');

        if (!container) return;

        container.innerHTML = '';

        if (cart.length === 0) {
            container.innerHTML = `
                <div class="alert alert-warning text-center">
                    Your cart is empty.
                    <br><br>
                    <a href="/menu" class="btn btn-dark">Explore Menu</a>
                </div>
            `;

            if (summary) summary.style.display = 'none';

            updateCartCount();
            return;
        }

        if (summary) summary.style.display = 'block';

        cart.forEach(function (item, index) {
            let subtotal = Number(item.price) * Number(item.quantity);

            container.innerHTML += `
                <div class="card p-3 mb-3">
                    <div class="row align-items-center">
                        <div class="col-md-2">
                            <img src="${item.image}"
                                 class="img-fluid rounded"
                                 style="height:90px; width:100%; object-fit:cover;"
                                 alt="${item.name}">
                        </div>

                        <div class="col-md-3">
                            <h5>${item.name}</h5>
                            <p class="mb-0">Price: ₹${item.price}</p>
                        </div>

                        <div class="col-md-2">
                            <label>Quantity</label>
                            <input type="number"
                                   class="form-control cart-quantity"
                                   min="1"
                                   max="20"
                                   value="${item.quantity}"
                                   data-index="${index}">
                        </div>

                        <div class="col-md-3">
                            <h6>Subtotal</h6>
                            <h5 class="text-success">₹${subtotal}</h5>
                        </div>

                        <div class="col-md-2">
                            <button class="btn btn-danger remove-item"
                                    data-index="${index}">
                                Remove
                            </button>
                        </div>
                    </div>
                </div>
            `;
        });

        let totalQuantity = cart.reduce(function (total, item) {
            return total + Number(item.quantity);
        }, 0);

        document.getElementById('total-quantity').textContent = totalQuantity;
        document.getElementById('total').textContent = calculateTotal(cart);

        updateCartCount();

        document.querySelectorAll('.remove-item').forEach(function (button) {
            button.addEventListener('click', function () {
                let index = Number(this.dataset.index);
                let cart = getCart();

                cart.splice(index, 1);

                saveCart(cart);
                displayCart();
            });
        });

        document.querySelectorAll('.cart-quantity').forEach(function (input) {
            input.addEventListener('change', function () {
                let index = Number(this.dataset.index);
                let quantity = Number(this.value);

                if (!Number.isInteger(quantity) || quantity < 1 || quantity > 20) {
                    alert('Enter quantity between 1 and 20.');
                    displayCart();
                    return;
                }

                let cart = getCart();

                cart[index].quantity = quantity;

                saveCart(cart);
                displayCart();
            });
        });
    }

    if (document.getElementById('cart-items')) {
        displayCart();
    }

    let checkoutTotal = document.getElementById('checkout-total');

    if (checkoutTotal) {
        let cart = getCart();

        if (cart.length === 0) {
            alert('Your cart is empty.');
            window.location.href = '/menu';
            return;
        }

        checkoutTotal.textContent = calculateTotal(cart);
    }

    let checkoutForm = document.getElementById('checkout-form');

    if (checkoutForm) {
        checkoutForm.addEventListener('submit', function (event) {
            let cart = getCart();

            if (cart.length === 0) {
                event.preventDefault();
                alert('Your cart is empty.');
                return;
            }

            let mobile = document.getElementById('customer-mobile').value.trim();

            if (!/^[0-9]{10}$/.test(mobile)) {
                event.preventDefault();
                alert('Enter a valid 10-digit mobile number.');
                return;
            }

            let hiddenCartInput = document.getElementById('cart-items-input');
            if (hiddenCartInput) {
                hiddenCartInput.value = JSON.stringify(cart);
            }

            saveCart([]);
        });
    }

});