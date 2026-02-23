<?php
$page = isset($_GET['page']) ? $_GET['page'] : 'catalog';
?>
<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Книжный магазин</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, sans-serif; background: #f5f5f5; }
        a { text-decoration: none; color: inherit; }
        button { cursor: pointer; border: none; font-family: inherit; }
        input { font-family: inherit; }
        
        .header {
            background: #fff;
            border-bottom: 1px solid #e0e0e0;
            padding: 15px 0;
            position: sticky;
            top: 0;
            z-index: 100;
        }
        .header-content {
            max-width: 1200px;
            margin: 0 auto;
            padding: 0 20px;
            display: flex;
            align-items: center;
            gap: 30px;
        }
        .logo {
            display: flex;
            align-items: center;
            gap: 10px;
            font-size: 20px;
            font-weight: 600;
        }
        .logo i {
            width: 40px;
            height: 40px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 8px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        .search {
            flex: 1;
            max-width: 400px;
            position: relative;
        }
        .search input {
            width: 100%;
            padding: 10px 40px 10px 15px;
            border: 1px solid #ddd;
            border-radius: 20px;
            outline: none;
        }
        .search button {
            position: absolute;
            right: 5px;
            top: 50%;
            transform: translateY(-50%);
            width: 30px;
            height: 30px;
            background: #667eea;
            color: white;
            border-radius: 50%;
        }
        .nav {
            display: flex;
            gap: 5px;
        }
        .nav a {
            padding: 8px 16px;
            border-radius: 6px;
            font-size: 14px;
            transition: 0.2s;
        }
        .nav a:hover, .nav a.active {
            background: #667eea;
            color: white;
        }
        .actions {
            display: flex;
            gap: 15px;
        }
        .action-btn {
            display: flex;
            flex-direction: column;
            align-items: center;
            gap: 3px;
            font-size: 12px;
            color: #666;
            position: relative;
        }
        .action-btn i {
            font-size: 18px;
        }
        .cart-count {
            position: absolute;
            top: -5px;
            right: -5px;
            width: 18px;
            height: 18px;
            background: #e91e63;
            color: white;
            border-radius: 50%;
            font-size: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 30px 20px;
        }
        
        .page-title {
            font-size: 28px;
            margin-bottom: 25px;
        }
        
        .books-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
        }
        .book-card {
            background: white;
            border-radius: 12px;
            overflow: hidden;
            box-shadow: 0 2px 8px rgba(0,0,0,0.08);
            transition: 0.2s;
        }
        .book-card:hover {
            transform: translateY(-4px);
            box-shadow: 0 8px 25px rgba(0,0,0,0.12);
        }
        .book-image {
            aspect-ratio: 2/3;
            overflow: hidden;
            position: relative;
        }
        .book-image img {
            width: 100%;
            height: 100%;
            object-fit: cover;
        }
        .book-badge {
            position: absolute;
            top: 10px;
            left: 10px;
            padding: 4px 10px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            font-size: 11px;
            border-radius: 4px;
        }
        .book-info {
            padding: 15px;
        }
        .book-title {
            font-size: 15px;
            font-weight: 600;
            margin-bottom: 5px;
            line-height: 1.3;
        }
        .book-author {
            font-size: 13px;
            color: #666;
            margin-bottom: 10px;
        }
        .book-price {
            display: flex;
            align-items: center;
            gap: 8px;
            margin-bottom: 12px;
        }
        .price-current {
            font-size: 18px;
            font-weight: 700;
            color: #667eea;
        }
        .price-old {
            font-size: 13px;
            color: #999;
            text-decoration: line-through;
        }
        .btn-add {
            width: 100%;
            padding: 10px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 6px;
            font-size: 13px;
            font-weight: 500;
            transition: 0.2s;
        }
        .btn-add:hover {
            opacity: 0.9;
        }
        
        .cart-layout {
            display: grid;
            grid-template-columns: 1fr 350px;
            gap: 30px;
        }
        .cart-items {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }
        .cart-item {
            display: grid;
            grid-template-columns: 80px 1fr 120px 100px 40px;
            gap: 15px;
            align-items: center;
            background: white;
            padding: 15px;
            border-radius: 10px;
        }
        .cart-item img {
            width: 80px;
            height: 120px;
            object-fit: cover;
            border-radius: 6px;
        }
        .cart-item-title {
            font-weight: 600;
            margin-bottom: 4px;
        }
        .cart-item-author {
            font-size: 13px;
            color: #666;
        }
        .qty-control {
            display: flex;
            align-items: center;
            gap: 8px;
        }
        .qty-control button {
            width: 28px;
            height: 28px;
            border: 1px solid #ddd;
            background: white;
            border-radius: 4px;
        }
        .qty-control input {
            width: 40px;
            text-align: center;
            border: 1px solid #ddd;
            border-radius: 4px;
            padding: 4px;
        }
        .cart-item-price {
            font-size: 16px;
            font-weight: 700;
            color: #667eea;
        }
        .cart-item-remove {
            color: #999;
            font-size: 16px;
        }
        .cart-item-remove:hover {
            color: #e91e63;
        }
        
        .cart-summary {
            background: white;
            padding: 25px;
            border-radius: 12px;
            height: fit-content;
            position: sticky;
            top: 90px;
        }
        .summary-title {
            font-size: 18px;
            font-weight: 600;
            margin-bottom: 20px;
        }
        .summary-row {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            border-bottom: 1px solid #eee;
            font-size: 14px;
        }
        .summary-row.discount {
            color: #4caf50;
        }
        .summary-total {
            display: flex;
            justify-content: space-between;
            padding: 20px 0;
            margin-top: 10px;
            border-top: 2px solid #eee;
            font-size: 18px;
            font-weight: 700;
        }
        .summary-total span:last-child {
            color: #667eea;
            font-size: 24px;
        }
        .btn-checkout {
            width: 100%;
            padding: 15px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 8px;
            font-size: 16px;
            font-weight: 600;
            margin-top: 15px;
        }
        .btn-checkout:hover {
            opacity: 0.9;
        }
        .cart-empty {
            text-align: center;
            padding: 60px 20px;
        }
        .cart-empty i {
            font-size: 64px;
            color: #ddd;
            margin-bottom: 20px;
        }
        .cart-empty h2 {
            font-size: 24px;
            margin-bottom: 10px;
        }
        .cart-empty p {
            color: #666;
            margin-bottom: 25px;
        }
        .btn-continue {
            display: inline-block;
            padding: 12px 30px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 6px;
        }
        
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            align-items: center;
            justify-content: center;
            z-index: 200;
        }
        .modal.active {
            display: flex;
        }
        .modal-content {
            background: white;
            padding: 30px;
            border-radius: 12px;
            width: 90%;
            max-width: 400px;
        }
        .modal-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }
        .modal-header h3 {
            font-size: 20px;
        }
        .modal-close {
            font-size: 20px;
            color: #999;
        }
        .form-group {
            margin-bottom: 15px;
        }
        .form-group label {
            display: block;
            font-size: 13px;
            margin-bottom: 5px;
            color: #666;
        }
        .form-group input {
            width: 100%;
            padding: 12px 15px;
            border: 1px solid #ddd;
            border-radius: 6px;
            outline: none;
        }
        .form-group input:focus {
            border-color: #667eea;
        }
        .btn-submit {
            width: 100%;
            padding: 12px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border-radius: 6px;
            font-size: 14px;
            font-weight: 500;
        }
        
        @media (max-width: 992px) {
            .books-grid {
                grid-template-columns: repeat(3, 1fr);
            }
            .cart-layout {
                grid-template-columns: 1fr;
            }
            .cart-summary {
                position: static;
            }
        }
        @media (max-width: 768px) {
            .header-content {
                flex-wrap: wrap;
                gap: 15px;
            }
            .search {
                order: 3;
                max-width: none;
                width: 100%;
            }
            .nav {
                display: none;
            }
            .books-grid {
                grid-template-columns: repeat(2, 1fr);
            }
            .cart-item {
                grid-template-columns: 60px 1fr;
            }
            .cart-item img {
                width: 60px;
                height: 90px;
            }
            .qty-control, .cart-item-price, .cart-item-remove {
                grid-column: 2;
            }
        }
    </style>
</head>
<body>

<header class="header">
    <div class="header-content">
        <a href="?page=catalog" class="logo">
            <i class="fas fa-book-open"></i>
            <span>Книжный магазин</span>
        </a>
        <div class="search">
            <input type="text" placeholder="Поиск книг...">
            <button><i class="fas fa-search"></i></button>
        </div>
        <nav class="nav">
            <a href="?page=catalog" class="<?php echo $page == 'catalog' ? 'active' : ''; ?>">Каталог</a>
            <a href="?page=cart" class="<?php echo $page == 'cart' ? 'active' : ''; ?>">Корзина</a>
        </nav>
        <div class="actions">
            <a href="?page=cart" class="action-btn">
                <i class="fas fa-shopping-cart"></i>
                <span class="cart-count" id="cartCount">3</span>
                <span>Корзина</span>
            </a>
            <button class="action-btn" onclick="toggleModal()">
                <i class="fas fa-user"></i>
                <span>Вход</span>
            </button>
        </div>
    </div>
</header>

<?php if ($page == 'catalog'): ?>

<div class="container">
    <h1 class="page-title">Каталог книг</h1>
    <div class="books-grid">
        <div class="book-card">
            <div class="book-image">
                <img src="https://images.unsplash.com/photo-1544947950-fa07a98d237f?w=300&h=450&fit=crop" alt="">
                <span class="book-badge">Бестселлер</span>
            </div>
            <div class="book-info">
                <div class="book-title">Мастер и Маргарита</div>
                <div class="book-author">Михаил Булгаков</div>
                <div class="book-price">
                    <span class="price-current">450 ₽</span>
                    <span class="price-old">590 ₽</span>
                </div>
                <button class="btn-add" onclick="addToCart()">В корзину</button>
            </div>
        </div>
        <div class="book-card">
            <div class="book-image">
                <img src="https://images.unsplash.com/photo-1589829085413-56de8ae18c73?w=300&h=450&fit=crop" alt="">
            </div>
            <div class="book-info">
                <div class="book-title">1984</div>
                <div class="book-author">Джордж Оруэлл</div>
                <div class="book-price">
                    <span class="price-current">380 ₽</span>
                </div>
                <button class="btn-add" onclick="addToCart()">В корзину</button>
            </div>
        </div>
        <div class="book-card">
            <div class="book-image">
                <img src="https://images.unsplash.com/photo-1512820790803-83ca734da794?w=300&h=450&fit=crop" alt="">
                <span class="book-badge">Новинка</span>
            </div>
            <div class="book-info">
                <div class="book-title">Преступление и наказание</div>
                <div class="book-author">Фёдор Достоевский</div>
                <div class="book-price">
                    <span class="price-current">520 ₽</span>
                    <span class="price-old">650 ₽</span>
                </div>
                <button class="btn-add" onclick="addToCart()">В корзину</button>
            </div>
        </div>
        <div class="book-card">
            <div class="book-image">
                <img src="https://images.unsplash.com/photo-1543002588-bfa74002ed7e?w=300&h=450&fit=crop" alt="">
            </div>
            <div class="book-info">
                <div class="book-title">Война и мир</div>
                <div class="book-author">Лев Толстой</div>
                <div class="book-price">
                    <span class="price-current">890 ₽</span>
                </div>
                <button class="btn-add" onclick="addToCart()">В корзину</button>
            </div>
        </div>
        <div class="book-card">
            <div class="book-image">
                <img src="https://images.unsplash.com/photo-1495640388908-05fa85288e61?w=300&h=450&fit=crop" alt="">
            </div>
            <div class="book-info">
                <div class="book-title">Анна Каренина</div>
                <div class="book-author">Лев Толстой</div>
                <div class="book-price">
                    <span class="price-current">420 ₽</span>
                </div>
                <button class="btn-add" onclick="addToCart()">В корзину</button>
            </div>
        </div>
        <div class="book-card">
            <div class="book-image">
                <img src="https://images.unsplash.com/photo-1516979187457-637abb4f9353?w=300&h=450&fit=crop" alt="">
                <span class="book-badge">Хит</span>
            </div>
            <div class="book-info">
                <div class="book-title">Евгений Онегин</div>
                <div class="book-author">Александр Пушкин</div>
                <div class="book-price">
                    <span class="price-current">350 ₽</span>
                    <span class="price-old">450 ₽</span>
                </div>
                <button class="btn-add" onclick="addToCart()">В корзину</button>
            </div>
        </div>
        <div class="book-card">
            <div class="book-image">
                <img src="https://images.unsplash.com/photo-1476275466078-4007374efbbe?w=300&h=450&fit=crop" alt="">
            </div>
            <div class="book-info">
                <div class="book-title">Герой нашего времени</div>
                <div class="book-author">Михаил Лермонтов</div>
                <div class="book-price">
                    <span class="price-current">320 ₽</span>
                </div>
                <button class="btn-add" onclick="addToCart()">В корзину</button>
            </div>
        </div>
        <div class="book-card">
            <div class="book-image">
                <img src="https://images.unsplash.com/photo-1519682337058-a94d519337bc?w=300&h=450&fit=crop" alt="">
                <span class="book-badge">Акция</span>
            </div>
            <div class="book-info">
                <div class="book-title">Отцы и дети</div>
                <div class="book-author">Иван Тургенев</div>
                <div class="book-price">
                    <span class="price-current">280 ₽</span>
                    <span class="price-old">380 ₽</span>
                </div>
                <button class="btn-add" onclick="addToCart()">В корзину</button>
            </div>
        </div>
    </div>
</div>

<?php elseif ($page == 'cart'): ?>

<div class="container">
    <h1 class="page-title">Корзина</h1>
    <div class="cart-layout">
        <div class="cart-items">
            <div class="cart-item">
                <img src="https://images.unsplash.com/photo-1544947950-fa07a98d237f?w=150&h=220&fit=crop" alt="">
                <div>
                    <div class="cart-item-title">Мастер и Маргарита</div>
                    <div class="cart-item-author">Михаил Булгаков</div>
                </div>
                <div class="qty-control">
                    <button onclick="updateQty(this, -1)"><i class="fas fa-minus"></i></button>
                    <input type="number" value="1" min="1">
                    <button onclick="updateQty(this, 1)"><i class="fas fa-plus"></i></button>
                </div>
                <div class="cart-item-price">450 ₽</div>
                <button class="cart-item-remove" onclick="removeItem(this)"><i class="fas fa-trash"></i></button>
            </div>
            <div class="cart-item">
                <img src="https://images.unsplash.com/photo-1589829085413-56de8ae18c73?w=150&h=220&fit=crop" alt="">
                <div>
                    <div class="cart-item-title">1984</div>
                    <div class="cart-item-author">Джордж Оруэлл</div>
                </div>
                <div class="qty-control">
                    <button onclick="updateQty(this, -1)"><i class="fas fa-minus"></i></button>
                    <input type="number" value="2" min="1">
                    <button onclick="updateQty(this, 1)"><i class="fas fa-plus"></i></button>
                </div>
                <div class="cart-item-price">760 ₽</div>
                <button class="cart-item-remove" onclick="removeItem(this)"><i class="fas fa-trash"></i></button>
            </div>
            <div class="cart-item">
                <img src="https://images.unsplash.com/photo-1512820790803-83ca734da794?w=150&h=220&fit=crop" alt="">
                <div>
                    <div class="cart-item-title">Преступление и наказание</div>
                    <div class="cart-item-author">Фёдор Достоевский</div>
                </div>
                <div class="qty-control">
                    <button onclick="updateQty(this, -1)"><i class="fas fa-minus"></i></button>
                    <input type="number" value="1" min="1">
                    <button onclick="updateQty(this, 1)"><i class="fas fa-plus"></i></button>
                </div>
                <div class="cart-item-price">520 ₽</div>
                <button class="cart-item-remove" onclick="removeItem(this)"><i class="fas fa-trash"></i></button>
            </div>
        </div>
        <div class="cart-summary">
            <div class="summary-title">Ваш заказ</div>
            <div class="summary-row">
                <span>Товары (4)</span>
                <span>1 730 ₽</span>
            </div>
            <div class="summary-row discount">
                <span>Скидка</span>
                <span>- 370 ₽</span>
            </div>
            <div class="summary-row">
                <span>Доставка</span>
                <span style="color: #4caf50;">Бесплатно</span>
            </div>
            <div class="summary-total">
                <span>Итого</span>
                <span>1 730 ₽</span>
            </div>
            <button class="btn-checkout">Оформить заказ</button>
        </div>
    </div>
</div>

<?php endif; ?>

<div class="modal" id="loginModal" onclick="closeModal(event)">
    <div class="modal-content" onclick="event.stopPropagation()">
        <div class="modal-header">
            <h3>Вход в аккаунт</h3>
            <button class="modal-close" onclick="toggleModal()"><i class="fas fa-times"></i></button>
        </div>
        <form>
            <div class="form-group">
                <label>Логин</label>
                <input type="text" placeholder="Введите логин">
            </div>
            <div class="form-group">
                <label>Пароль</label>
                <input type="password" placeholder="Введите пароль">
            </div>
            <button type="submit" class="btn-submit">Войти</button>
        </form>
    </div>
</div>

<script>
function toggleModal() {
    document.getElementById('loginModal').classList.toggle('active');
}
function closeModal(e) {
    if (e.target === e.currentTarget) toggleModal();
}
function addToCart() {
    let count = parseInt(document.getElementById('cartCount').textContent);
    document.getElementById('cartCount').textContent = count + 1;
    alert('Добавлено в корзину!');
}
function updateQty(btn, change) {
    let input = btn.parentElement.querySelector('input');
    let val = parseInt(input.value) + change;
    if (val < 1) val = 1;
    input.value = val;
}
function removeItem(btn) {
    btn.closest('.cart-item').remove();
}
</script>

</body>
</html>
