function showCategory(category) {
    // Hide all categories
    document.getElementById('All').style.display = 'none';
    document.getElementById('Hot-Drinks').style.display = 'none';
    document.getElementById('Cold-Drinks').style.display = 'none';
    // Show selected
    document.getElementById(category).style.display = 'block';
}

function initAddToCartButtons() {
    const productMap = {
        'Espresso': {id: 'espresso', name: 'Espresso', price: '2.99', image: '/coffee-shop/img/1 (1).png'},
        'Latte': {id: 'latte', name: 'Latte', price: '4.49', image: '/coffee-shop/img/1 (3).png'},
        'Cappuccino': {id: 'cappuccino', name: 'Cappuccino', price: '3.99', image: '/coffee-shop/img/1 (2).png'},
        'Mocha': {id: 'mocha', name: 'Mocha', price: '4.49', image: '/coffee-shop/img/1 (4).png'},
        'Americano': {id: 'americano', name: 'Americano', price: '3.49', image: '/coffee-shop/img/1 (5).png'},
        'Macchiato': {id: 'macchiato', name: 'Macchiato', price: '4.29', image: '/coffee-shop/img/1 (1).png'},
        'Frappuccino': {id: 'frappuccino', name: 'Frappuccino', price: '4.99', image: '/coffee-shop/img/1 (2).png'},
        'Flat White': {id: 'flat_white', name: 'Flat White', price: '4.29', image: '/coffee-shop/img/1 (3).png'},
        'Cortado': {id: 'cortado', name: 'Cortado', price: '3.99', image: '/coffee-shop/img/1 (4).png'},
        'Affogato': {id: 'affogato', name: 'Affogato', price: '5.49', image: '/coffee-shop/img/1 (5).png'},
        'Iced Coffee': {id: 'iced_coffee', name: 'Iced Coffee', price: '3.99', image: '/coffee-shop/img/1 (6).png'},
        'Iced Latte': {id: 'iced_latte', name: 'Iced Latte', price: '4.49', image: '/coffee-shop/img/1 (7).png'}
    };

    document.querySelectorAll('.drink-list-btn').forEach(button => {
        button.addEventListener('click', function () {
            const card = button.closest('.drink-item, .deal-item, .item');
            if (!card) {
                return;
            }
            const nameElem = card.querySelector('h2');
            const name = nameElem ? nameElem.textContent.trim() : '';
            const product = productMap[name];
            if (!product) {
                return;
            }

            const form = document.createElement('form');
            form.method = 'post';
            form.action = '/coffee-shop/home/cart.php';

            const fields = {
                action: 'add',
                product_id: product.id,
                product_name: product.name,
                product_price: product.price,
                product_image: product.image,
                quantity: 1
            };

            for (const key in fields) {
                const input = document.createElement('input');
                input.type = 'hidden';
                input.name = key;
                input.value = fields[key];
                form.appendChild(input);
            }

            document.body.appendChild(form);
            form.submit();
        });
    });
}

function getSavedUsers() {
    const data = localStorage.getItem('coffeeShopUsers');
    return data ? JSON.parse(data) : [];
}

function saveUsers(users) {
    localStorage.setItem('coffeeShopUsers', JSON.stringify(users));
}

function setAuthCookie(username) {
    const expires = new Date();
    expires.setTime(expires.getTime() + 7 * 24 * 60 * 60 * 1000);
    document.cookie = `user=${encodeURIComponent(username)}; expires=${expires.toUTCString()}; path=/coffee-shop/`;
}

function showAuthMessage(message, isError = false) {
    const messageContainer = document.getElementById('authMessage');
    if (!messageContainer) return;
    messageContainer.textContent = message;
    messageContainer.style.color = isError ? '#ffdddd' : '#d4ffd4';
    messageContainer.style.padding = '0.75rem 1rem';
    messageContainer.style.marginBottom = '1rem';
    messageContainer.style.borderRadius = '8px';
    messageContainer.style.backgroundColor = isError ? 'rgba(255, 0, 0, 0.15)' : 'rgba(0, 255, 0, 0.12)';
}

function initAuthForms() {
    const registerForm = document.getElementById('registerForm');
    if (registerForm) {
        registerForm.addEventListener('submit', function (event) {
            event.preventDefault();

            const username = document.getElementById('registerUsername').value.trim();
            const email = document.getElementById('registerEmail').value.trim();
            const password = document.getElementById('registerPassword').value;
            const confirmPassword = document.getElementById('registerConfirmPassword').value;

            if (!username || !email || !password || !confirmPassword) {
                showAuthMessage('Please fill in all registration fields.', true);
                return;
            }

            if (password !== confirmPassword) {
                showAuthMessage('Passwords do not match.', true);
                return;
            }

            const users = getSavedUsers();
            if (users.some(user => user.username === username)) {
                showAuthMessage('This username is already taken.', true);
                return;
            }

            users.push({ username, email, password });
            saveUsers(users);
            showAuthMessage('Registration successful. Redirecting to login...', false);

            setTimeout(() => {
                window.location.href = '/coffee-shop/home/login.php';
            }, 1300);
        });
    }

    const loginForm = document.getElementById('loginForm');
    if (loginForm) {
        loginForm.addEventListener('submit', function (event) {
            event.preventDefault();

            const username = document.getElementById('loginUsername').value.trim();
            const password = document.getElementById('loginPassword').value;
            const redirectInput = document.querySelector('input[name="redirect"]');
            const redirect = redirectInput ? redirectInput.value : '';

            const users = getSavedUsers();
            const user = users.find(user => user.username === username && user.password === password);
            if (!user) {
                showAuthMessage('Invalid username or password.', true);
                return;
            }

            setAuthCookie(username);
            showAuthMessage('Login successful. Redirecting...', false);
            setTimeout(() => {
                window.location.href = redirect === 'checkout' ? '/coffee-shop/home/checkout.php' : '/coffee-shop/home/main.php';
            }, 900);
        });
    }
}

document.addEventListener('DOMContentLoaded', function () {
    initAddToCartButtons();
    initAuthForms();
});