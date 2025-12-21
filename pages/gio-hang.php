<?php
session_start();
?>
<!DOCTYPE html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Giỏ hàng - Cửa hàng sữa</title>
    <link rel="stylesheet" href="../assets/css/giao-dien.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .title {
            text-align: center;
            padding: 20px 0;
            font-size: 28px;
            color: #333;
        }
        .empty-cart {
            text-align: center;
            padding: 60px 20px;
            background: white;
            border-radius: 12px;
            margin: 20px 0;
        }
        .empty-cart i {
            font-size: 80px;
            color: #ddd;
            margin-bottom: 20px;
        }
        .empty-cart h2 {
            color: #777;
            margin-bottom: 20px;
        }
        .empty-cart a {
            display: inline-block;
            padding: 12px 30px;
            background: #007bff;
            color: white;
            text-decoration: none;
            border-radius: 8px;
            margin-top: 10px;
        }
        .cart-summary {
            background: white;
            padding: 20px;
            border-radius: 12px;
            margin: 20px 0;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .cart-summary h2 {
            color: #333;
            border-bottom: 2px solid #f0f0f0;
            padding-bottom: 10px;
            margin-bottom: 15px;
        }
        .summary-row {
            display: flex;
            justify-content: space-between;
            padding: 10px 0;
            font-size: 16px;
        }
        .summary-row.total {
            border-top: 2px solid #f0f0f0;
            margin-top: 10px;
            padding-top: 15px;
            font-weight: bold;
            font-size: 20px;
            color: #d70000;
        }
        .discount-section {
            background: #f8f9fa;
            padding: 15px;
            border-radius: 8px;
            margin: 15px 0;
        }
        .discount-section input {
            width: calc(100% - 120px);
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 6px;
            display: inline-block;
        }
        .discount-section button {
            width: 100px;
            padding: 10px;
            background: #28a745;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            margin-left: 10px;
        }
        .discount-result {
            margin-top: 10px;
            padding: 8px;
            background: #d4edda;
            color: #155724;
            border-radius: 6px;
            display: none;
        }
        .discount-result.error {
            background: #f8d7da;
            color: #721c24;
        }
        .delete-btn {
            background: #dc3545;
            color: white;
            border: none;
            padding: 8px 15px;
            border-radius: 6px;
            cursor: pointer;
            font-size: 14px;
        }
        .delete-btn:hover {
            background: #c82333;
        }
        #cartItems .product-card {
            display: flex;
            gap: 15px;
            align-items: center;
            margin-bottom: 15px;
            padding: 15px;
        }
        #cartItems .product-card img {
            width: 120px;
            height: 90px;
            object-fit: contain;
        }
        #cartItems .product-info {
            flex: 1;
        }
        #cartItems .product-info h3 {
            margin-bottom: 8px;
            color: #333;
        }
        #cartItems .product-info p {
            color: #d70000;
            font-size: 18px;
            font-weight: bold;
        }
        .loading {
            text-align: center;
            padding: 20px;
            display: none;
        }
        .loading i {
            font-size: 30px;
            animation: spin 1s linear infinite;
        }
        @keyframes spin {
            0% { transform: rotate(0deg); }
            100% { transform: rotate(360deg); }
        }
    </style>
</head>
<body>

<header>
    <div class="container header-container">
        <div class="logo">
            <a href="index.php"><img src="../assets/images/logo.jpg" alt="logo"></a>
        </div>
        <nav>
            <ul class="main-menu">
                <li><a href="index.php">Trang chủ</a></li>
                <li><a href="phan-loai.php">Phân loại</a></li>
                <li><a href="khuyen-mai.php">Khuyến mãi</a></li>
                <li><a href="gio-hang.php">Giỏ hàng</a></li>
                <li><a href="hoa-don.php">Hóa đơn</a></li>
                <li><a href="tai-khoan.php">Tài khoản</a></li>
            </ul>
        </nav>
        <a href="gio-hang.php" class="cart-btn">
            <i class="fa fa-shopping-cart"></i>
            Giỏ hàng <span id="cartCount" class="cart-count">0</span>
        </a>
    </div>
</header>

<main class="container">
    <h1 class="title">Giỏ hàng của bạn</h1>

    <div class="loading" id="loadingIndicator">
        <i class="fas fa-spinner"></i>
        <p>Đang xử lý đơn hàng...</p>
    </div>

    <!-- Hiển thị khi giỏ hàng trống -->
    <div id="emptyCartMessage" style="display: none;">
        <div class="empty-cart">
            <i class="fas fa-shopping-cart"></i>
            <h2>Giỏ hàng của bạn đang trống</h2>
            <p>Hãy thêm sản phẩm vào giỏ hàng để tiếp tục mua sắm!</p>
            <a href="index.php"><i class="fas fa-arrow-left"></i> Tiếp tục mua sắm</a>
        </div>
    </div>

    <!-- Hiển thị khi có sản phẩm -->
    <div id="cartContent" style="display: none;">
        <!-- Danh sách sản phẩm -->
        <div id="cartItems"></div>

        <!-- Tóm tắt đơn hàng -->
        <div class="cart-summary">
            <h2><i class="fas fa-receipt"></i> Tóm tắt đơn hàng</h2>
            
            <div class="summary-row">
                <span>Tổng tiền hàng:</span>
                <span id="subtotal">0đ</span>
            </div>
            
            <div class="summary-row">
                <span>Phí vận chuyển:</span>
                <span id="shipCost">0đ</span>
            </div>
            
            <div class="discount-section">
                <label><strong>Mã giảm giá:</strong></label>
                <input type="text" id="discountCode" placeholder="Nhập mã (VD: GIAM20, GIAM10P, GIAM50K)">
                <button onclick="applyDiscountAndUpdate()">Áp dụng</button>
                <div id="discountResult" class="discount-result"></div>
            </div>
            
            <div class="summary-row" id="discountRow" style="display: none; color: #28a745;">
                <span>Giảm giá:</span>
                <span id="discountAmount">0đ</span>
            </div>
            
            <div class="summary-row total">
                <span>Tổng thanh toán:</span>
                <span id="totalPrice">0đ</span>
            </div>
        </div>

        <!-- Form thông tin giao hàng -->
        <div class="checkout-box">
            <h2><i class="fas fa-shipping-fast"></i> Thông tin giao hàng</h2>
            
            <label>Họ và tên <span style="color:red">*</span></label>
            <input type="text" id="fullname" placeholder="Nhập họ và tên" required 
                   value="<?php echo isset($_SESSION['user']) ? htmlspecialchars($_SESSION['user']['ho_ten']) : ''; ?>">
            
            <label>Số điện thoại <span style="color:red">*</span></label>
            <input type="text" id="phone" placeholder="Nhập số điện thoại" required
                   value="<?php echo isset($_SESSION['user']) ? htmlspecialchars($_SESSION['user']['so_dien_thoai'] ?? '') : ''; ?>">
            
            <label>Địa chỉ giao hàng <span style="color:red">*</span></label>
            <input type="text" id="address" placeholder="Nhập địa chỉ đầy đủ" required
                   value="<?php echo isset($_SESSION['user']) ? htmlspecialchars($_SESSION['user']['dia_chi'] ?? '') : ''; ?>">
            
            <label>Ghi chú</label>
            <textarea id="note" placeholder="Ghi chú cho đơn hàng (không bắt buộc)"></textarea>

            <div style="display: flex; gap: 10px; margin-top: 20px;">
    <button onclick="thanhToanCOD()" class="checkout-btn" style="flex: 1; background: #28a745;">
        <i class="fas fa-money-bill-wave"></i> Thanh toán khi nhận hàng (COD)
    </button>
    
    <button onclick="thanhToanVNPay()" class="checkout-btn" style="flex: 1; background: #0066cc;">
        <i class="fas fa-credit-card"></i> Thanh toán VNPay
    </button>
</div>

        </div>
    </div>
</main>

<footer>
    <div class="container footer-content">
        <div class="footer-section">
            <h3>Về chúng tôi</h3>
            <p>Cửa hàng sữa uy tín – chất lượng hàng đầu.</p>
        </div>
        <div class="footer-section">
            <h3>Liên hệ</h3>
            <p>Email: cuaHangSua@gmail.com</p>
            <p>SĐT: 0123 456 789</p>
        </div>
        <div class="footer-section">
            <h3>Mạng xã hội</h3>
            <p>Facebook • YouTube • Instagram</p>
        </div>
    </div>
</footer>

<script src="../assets/js/chuc-nang.js"></script>
<script>
// Render giỏ hàng khi trang load
window.addEventListener('load', function() {
    renderCartPage();
});

function renderCartPage() {
    const cart = JSON.parse(localStorage.getItem("cart")) || [];
    const cartCount = document.getElementById("cartCount");
    const emptyMessage = document.getElementById("emptyCartMessage");
    const cartContent = document.getElementById("cartContent");
    const cartItems = document.getElementById("cartItems");
    
    // Update cart count
    if (cartCount) cartCount.innerText = cart.length;
    
    // Kiểm tra giỏ hàng trống
    if (cart.length === 0) {
        emptyMessage.style.display = "block";
        cartContent.style.display = "none";
        return;
    }
    
    // Hiển thị giỏ hàng
    emptyMessage.style.display = "none";
    cartContent.style.display = "block";
    
    // Render sản phẩm
    cartItems.innerHTML = "";
    let subtotal = 0;
    
    cart.forEach((item, index) => {
        subtotal += item.price;
        
        const div = document.createElement("div");
        div.className = "product-card";
        div.innerHTML = `
            <img src="${item.img}" alt="${item.name}">
            <div class="product-info">
                <h3>${item.name}</h3>
                <p>${item.price.toLocaleString()}đ</p>
            </div>
            <button class="delete-btn" onclick="removeFromCart(${index})">
                <i class="fas fa-trash"></i> Xóa
            </button>
        `;
        cartItems.appendChild(div);
    });
    
    // Tính phí ship
    const ship = calculateShip(subtotal);
    
    // Hiển thị tổng
    document.getElementById("subtotal").innerText = subtotal.toLocaleString() + "đ";
    document.getElementById("shipCost").innerText = ship.toLocaleString() + "đ";
    document.getElementById("totalPrice").innerText = (subtotal + ship).toLocaleString() + "đ";
}

function removeFromCart(index) {
    if (confirm("Bạn có chắc muốn xóa sản phẩm này?")) {
        let cart = JSON.parse(localStorage.getItem("cart")) || [];
        cart.splice(index, 1);
        localStorage.setItem("cart", JSON.stringify(cart));
        renderCartPage();
    }
}

function applyDiscountAndUpdate() {
    const code = document.getElementById("discountCode").value.trim().toUpperCase();
    const resultDiv = document.getElementById("discountResult");
    const discountRow = document.getElementById("discountRow");
    const discountAmount = document.getElementById("discountAmount");
    
    if (!code) {
        resultDiv.style.display = "block";
        resultDiv.className = "discount-result error";
        resultDiv.innerText = "Vui lòng nhập mã giảm giá!";
        setTimeout(() => resultDiv.style.display = "none", 3000);
        return;
    }
    
    const cart = JSON.parse(localStorage.getItem("cart")) || [];
    const subtotal = cart.reduce((sum, item) => sum + item.price, 0);
    const ship = calculateShip(subtotal);
    
    let discount = 0;
    let message = "";
    
    if (code === "GIAM20") {
        discount = 20000;
        message = "Áp dụng thành công! Giảm 20.000đ";
    } else if (code === "GIAM10P") {
        discount = Math.round(subtotal * 0.10);
        message = "Áp dụng thành công! Giảm 10%";
    } else if (code === "GIAM50K") {
        discount = 50000;
        message = "Áp dụng thành công! Giảm 50.000đ";
    } else {
        resultDiv.style.display = "block";
        resultDiv.className = "discount-result error";
        resultDiv.innerText = "Mã giảm giá không hợp lệ!";
        setTimeout(() => resultDiv.style.display = "none", 3000);
        return;
    }
    
    // Hiển thị thông báo
    resultDiv.style.display = "block";
    resultDiv.className = "discount-result";
    resultDiv.innerText = message;
    
    // Hiển thị dòng giảm giá
    discountRow.style.display = "flex";
    discountAmount.innerText = "-" + discount.toLocaleString() + "đ";
    
    // Cập nhật tổng
    const finalTotal = subtotal + ship - discount;
    document.getElementById("totalPrice").innerText = (finalTotal > 0 ? finalTotal : 0).toLocaleString() + "đ";
    
    // Lưu discount vào window
    window.currentDiscount = { discount, text: message };
}

function thanhToanCOD() {
    const cart = JSON.parse(localStorage.getItem("cart")) || [];
    
    if (cart.length === 0) {
        alert("Giỏ hàng trống! Vui lòng thêm sản phẩm trước khi đặt hàng.");
        return;
    }
    
    const fullname = document.getElementById("fullname").value.trim();
    const phone = document.getElementById("phone").value.trim();
    const address = document.getElementById("address").value.trim();
    const note = document.getElementById("note").value.trim();
    
    // Validation
    if (!fullname) {
        alert("Vui lòng nhập họ và tên!");
        document.getElementById("fullname").focus();
        return;
    }
    
    if (!phone) {
        alert("Vui lòng nhập số điện thoại!");
        document.getElementById("phone").focus();
        return;
    }
    
    if (!address) {
        alert("Vui lòng nhập địa chỉ giao hàng!");
        document.getElementById("address").focus();
        return;
    }
    
    // Tính toán
    const subtotal = cart.reduce((sum, item) => sum + item.price, 0);
    const ship = calculateShip(subtotal);
    const discountData = window.currentDiscount || { discount: 0, text: "Không áp dụng" };
    const finalTotal = subtotal + ship - discountData.discount;
    
    // Hiển thị loading
    document.getElementById("loadingIndicator").style.display = "block";
    document.getElementById("cartContent").style.opacity = "0.5";
    
    // Gửi đơn hàng lên server
    fetch('../auth/process_order.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({
            fullname: fullname,
            phone: phone,
            address: address,
            note: note,
            items: cart,
            total: subtotal,
            ship: ship,
            discount: discountData.discount,
            finalTotal: finalTotal > 0 ? finalTotal : 0
        })
    })
    .then(response => response.json())
    .then(data => {
        document.getElementById("loadingIndicator").style.display = "none";
        document.getElementById("cartContent").style.opacity = "1";
        
        if (data.success) {
            // Lưu hóa đơn vào localStorage (cho trang hóa đơn)
            const bill = {
                items: cart,
                total: subtotal,
                ship: ship,
                discountText: discountData.text,
                discountValue: discountData.discount,
                final: finalTotal > 0 ? finalTotal : 0,
                fullname: fullname,
                phone: phone,
                address: address,
                note: note || "Không có ghi chú",
                method: "Thanh toán khi nhận hàng (COD)",
                date: new Date().toLocaleString('vi-VN'),
                order_id: data.order_id
            };
            
            let bills = JSON.parse(localStorage.getItem("bills")) || [];
            bills.push(bill);
            localStorage.setItem("bills", JSON.stringify(bills));
            
            // Xóa giỏ hàng
            localStorage.removeItem("cart");
            window.currentDiscount = null;
            
            alert("✅ Đặt hàng thành công!\n\nĐơn hàng #" + data.order_id + " đã được ghi nhận.\nChúng tôi sẽ liên hệ sớm nhất!");
            window.location.href = "hoa-don.php";
        } else {
            alert("❌ Lỗi: " + data.message);
        }
    })
    .catch(error => {
        document.getElementById("loadingIndicator").style.display = "none";
        document.getElementById("cartContent").style.opacity = "1";
        alert("❌ Có lỗi xảy ra khi đặt hàng. Vui lòng thử lại!");
        console.error('Error:', error);
    });
}
// Hàm thanh toán VNPay
function thanhToanVNPay() {
    const cart = JSON.parse(localStorage.getItem("cart")) || [];
    
    if (cart.length === 0) {
        alert("Giỏ hàng trống! Vui lòng thêm sản phẩm trước khi đặt hàng.");
        return;
    }
    
    const fullname = document.getElementById("fullname").value.trim();
    const phone = document.getElementById("phone").value.trim();
    const address = document.getElementById("address").value.trim();
    const note = document.getElementById("note").value.trim();
    
    // Validation
    if (!fullname) {
        alert("Vui lòng nhập họ và tên!");
        document.getElementById("fullname").focus();
        return;
    }
    
    if (!phone) {
        alert("Vui lòng nhập số điện thoại!");
        document.getElementById("phone").focus();
        return;
    }
    
    if (!address) {
        alert("Vui lòng nhập địa chỉ giao hàng!");
        document.getElementById("address").focus();
        return;
    }
    
    // Tính toán
    const subtotal = cart.reduce((sum, item) => sum + item.price, 0);
    const ship = calculateShip(subtotal);
    const discountData = window.currentDiscount || { discount: 0, text: "Không áp dụng" };
    const finalTotal = subtotal + ship - discountData.discount;
    
    // Hiển thị loading
    document.getElementById("loadingIndicator").style.display = "block";
    document.getElementById("cartContent").style.opacity = "0.5";
    
    // Gửi đơn hàng lên server
    fetch('../auth/process_order.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/json',
        },
        body: JSON.stringify({
            fullname: fullname,
            phone: phone,
            address: address,
            note: note,
            items: cart,
            total: subtotal,
            ship: ship,
            discount: discountData.discount,
            finalTotal: finalTotal > 0 ? finalTotal : 0,
            paymentMethod: 'VNPay'
        })
    })
    .then(response => response.json())
    .then(data => {
        document.getElementById("loadingIndicator").style.display = "none";
        document.getElementById("cartContent").style.opacity = "1";
        
        if (data.success) {
            // Lưu hóa đơn vào localStorage
            const bill = {
                items: cart,
                total: subtotal,
                ship: ship,
                discountText: discountData.text,
                discountValue: discountData.discount,
                final: finalTotal > 0 ? finalTotal : 0,
                fullname: fullname,
                phone: phone,
                address: address,
                note: note || "Không có ghi chú",
                method: "VNPay",
                date: new Date().toLocaleString('vi-VN'),
                order_id: data.order_id
            };
            
            let bills = JSON.parse(localStorage.getItem("bills")) || [];
            bills.push(bill);
            localStorage.setItem("bills", JSON.stringify(bills));
            
            // Xóa giỏ hàng
            localStorage.removeItem("cart");
            window.currentDiscount = null;
            
            // Tạo form để chuyển sang VNPay
            const form = document.createElement('form');
            form.method = 'POST';
            form.action = '../payment/vnpay_payment.php';
            
            const fields = {
                'order_id': data.order_id,
                'amount': finalTotal > 0 ? finalTotal : 0,
                'order_info': 'Thanh toan don hang #' + data.order_id,
                'customer_name': fullname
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
        } else {
            alert("❌ Lỗi: " + data.message);
        }
    })
    .catch(error => {
        document.getElementById("loadingIndicator").style.display = "none";
        document.getElementById("cartContent").style.opacity = "1";
        alert("❌ Có lỗi xảy ra khi đặt hàng. Vui lòng thử lại!");
        console.error('Error:', error);
    });
}
</script>

</body>
</html>