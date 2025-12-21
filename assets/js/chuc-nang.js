// ====== DỮ LIỆU SẢN PHẨM ======
// ✅ SỬA ĐƯỜNG DẪN ẢNH
let products = [
    { id:1, name:"Thùng sữa Vinamilk", price:300000, old:360000, img:"../assets/images/product1.jpg", date:"10/01/2026" },
    { id:2, name:"Sữa Vinamilk ít đường", price:300000, old:360000, img:"../assets/images/product2.jpg", date:"08/09/2027" },
    { id:3, name:"Sữa bột Vinamilk cao cấp", price:180000, old:260000, img:"../assets/images/product3.jpg", date:"21/11/2026" },
    { id:4, name:"Green Farm – Sữa hữu cơ", price:400000, old:480000, img:"../assets/images/product4.jpg", date:"08/04/2025" },
    { id:5, name:"Vinamil 100% có đường - Sữa Tiệt Trùng", price:374388, old:480000, img:"../assets/images/product7.jpg", date:"08/04/2025" },
    { id:6, name:"Dielac Aloha 4", price:243777, old:480000, img:"../assets/images/product8.jpg", date:"08/04/2025" },
    { id:7, name:"Vinamilk 100+ Energy", price:150000, old:180000, img:"../assets/images/product5.jpg", date:"14/02/2027" },
    { id:8, name:"Vinamilk Alpha Gold", price:460000, old:530000, img:"../assets/images/product6.jpg", date:"02/12/2027" }
];

// helper parse date từ dd/mm/yyyy
function parseDateDMY(str) {
    if (!str) return new Date();
    let parts = str.split('/');
    if (parts.length !== 3) return new Date(str);
    return new Date(parseInt(parts[2]), parseInt(parts[1])-1, parseInt(parts[0]));
}

// ====== GIỎ HÀNG TOÀN CỤC ======
let cart = JSON.parse(localStorage.getItem("cart")) || [];

// ====== RENDER ITEM DÙNG CHUNG ======
function renderItem(p, container) {
    if (typeof container === "string") container = document.getElementById(container);

    let div = document.createElement("div");
    div.className = "product-card";

    // badge giảm
    let discountPct = 0;
    if (p.old && p.old > 0) discountPct = Math.round((1 - p.price / p.old) * 100);
    if (discountPct > 0) {
        let b = document.createElement("div");
        b.className = "discount-badge";
        b.innerText = `-${discountPct}%`;
        div.appendChild(b);
    }

    div.innerHTML += `
        <img src="${p.img}" alt="${p.name}">
        <h3 class="product-title">${p.name}</h3>
        <p>HSD: ${p.date || ""}</p>
        <div class="product-price">
            <p class="original-price">${p.old.toLocaleString()}đ</p>
            <p class="sale-price">${p.price.toLocaleString()}đ</p>
        </div>
        <button class="add-to-cart" onclick="addToCart(${p.id})">Thêm vào giỏ hàng</button>
    `;

    container.appendChild(div);
}

// ====== LOAD SẢN PHẨM TRÊN TRANG CHỦ ======
function renderList() {
    const list = document.getElementById("productList");
    if (!list) return;
    list.innerHTML = "";
    products.forEach(p => renderItem(p, list));
}

window.addEventListener("load", function() {
    if (document.getElementById("productList")) {
        renderList();
        updateCartCount();
    }
    updateCartCount();
});

// ====== SEARCH ======
function searchProduct() {
    let q = document.getElementById("searchBox").value.toLowerCase();
    let list = document.getElementById("productList");
    if (!list) return;
    list.innerHTML = "";
    products.filter(p => p.name.toLowerCase().includes(q)).forEach(p => renderItem(p, list));
}

// ====== SORT ======
function sortProducts() {
    let type = document.getElementById("sortSelect").value;
    if (type === "asc") products.sort((a,b) => a.price - b.price);
    else if (type === "desc") products.sort((a,b) => b.price - a.price);
    else if (type === "new") products.sort((a,b) => parseDateDMY(b.date) - parseDateDMY(a.date));
    renderList();
}

// ====== GIỎ HÀNG: add/remove/update count ======
function addToCart(id) {
    let item = products.find(p => p.id === id);
    if (!item) return alert("Sản phẩm không tồn tại");
    cart.push(item);
    localStorage.setItem("cart", JSON.stringify(cart));
    updateCartCount();
    alert("Đã thêm vào giỏ hàng");
}

function updateCartCount() {
    let el = document.getElementById("cartCount");
    if (el) el.innerText = cart.length;
}

function renderCartFromExternal() {
    let box = document.getElementById("cartItems");
    if (!box) return;
    box.innerHTML = "";
    if (cart.length === 0) {
        box.innerHTML = "<p style='font-size:18px;'>Giỏ hàng trống!</p>";
        document.getElementById("totalPrice").innerText = "0";
        document.getElementById("shipCost") && (document.getElementById("shipCost").innerText = "0");
        return;
    }
    let total = 0;
    cart.forEach((p,i) => {
        total += p.price;
        let div = document.createElement("div");
        div.className = "product-card";
        div.innerHTML = `
            <img src="${p.img}" alt="${p.name}" style="width:140px;height:90px;object-fit:contain;margin-right:12px;">
            <div>
                <h3>${p.name}</h3>
                <p>Giá: ${p.price.toLocaleString()}đ</p>
                <button onclick="removeFromCart(${i})" class="delete-btn">Xóa</button>
            </div>
        `;
        box.appendChild(div);
    });
    document.getElementById("totalPrice").innerText = total.toLocaleString();

    let ship = calculateShip(total);
    document.getElementById("shipCost") && (document.getElementById("shipCost").innerText = ship.toLocaleString());
    updateCartCount();
}

function removeFromCart(index) {
    cart.splice(index,1);
    localStorage.setItem("cart", JSON.stringify(cart));
    renderCartFromExternal();
}

// ====== DISCOUNT (MÃ GIẢM GIÁ) ======
function applyDiscount(code, total) {
    let discount = 0;
    let text = "Không áp dụng";
    if (!code) return {discount, text};

    code = code.trim().toUpperCase();
    if (code === "GIAM20") {
        discount = 20000;
        text = "Giảm 20.000đ";
    } else if (code === "GIAM10P") {
        discount = Math.round(total * 0.10);
        text = "Giảm 10%";
    } else if (code === "GIAM50K") {
        discount = 50000;
        text = "Giảm 50.000đ";
    } else {
        text = "Mã không hợp lệ";
    }
    return {discount, text};
}

function applyDiscountAndUpdate() {
    let code = document.getElementById("discountCode").value;
    let total = cart.reduce((s,p) => s + p.price, 0);
    let res = applyDiscount(code, total);
    let el = document.getElementById("discountResult");
    if (res.discount > 0) {
        el.innerText = res.text + " (đã lưu cho đơn)";
    } else {
        el.innerText = res.text;
    }
    window.currentDiscount = res;
    document.getElementById("shipCost") && (document.getElementById("shipCost").innerText = calculateShip(total).toLocaleString());
}

// ====== PHÍ VẬN CHUYỂN ======
function calculateShip(total) {
    if (total > 500000) return 0;
    if (total > 200000) return 20000;
    return 40000;
}

// ====== THANH TOÁN (COD) ======
function thanhToanCOD() {
    if (cart.length === 0) return alert("Giỏ hàng trống!");

    let fullname = (document.getElementById("fullname") || {}).value || "";
    let phone = (document.getElementById("phone") || {}).value || "";
    let address = (document.getElementById("address") || {}).value || "";
    let note = (document.getElementById("note") || {}).value || "";

    if (!fullname.trim() || !phone.trim() || !address.trim()) {
        return alert("Vui lòng nhập họ tên, số điện thoại và địa chỉ giao hàng!");
    }

    let total = cart.reduce((s,p) => s + p.price, 0);
    let ship = calculateShip(total);
    let discountData = window.currentDiscount || {discount:0, text:"Không áp dụng"};
    let final = total + ship - discountData.discount;
    if (final < 0) final = 0;

    let bill = {
        items: cart,
        total: total,
        ship: ship,
        discountText: discountData.text,
        discountValue: discountData.discount,
        final: final,
        fullname: fullname,
        phone: phone,
        address: address,
        note: note,
        method: "Thanh toán khi nhận hàng",
        date: new Date().toLocaleString()
    };

    let bills = JSON.parse(localStorage.getItem("bills")) || [];
    bills.push(bill);
    localStorage.setItem("bills", JSON.stringify(bills));

    cart = [];
    localStorage.removeItem("cart");
    window.currentDiscount = null;

    alert("Đặt hàng thành công! Chuyển đến trang hóa đơn...");
    window.location.href = "hoa-don.php";
}
// ====== DISCOUNT (MÃ GIẢM GIÁ) ======
function applyDiscount(code, total) {
    let discount = 0;
    let text = "Không áp dụng";
    if (!code) return {discount, text};

    code = code.trim().toUpperCase();
    
    // ĐƠN GIẢN: Giữ nguyên logic cũ hoặc fetch từ API
    if (code === "GIAM20") {
        discount = 20000;
        text = "Giảm 20.000đ";
    } else if (code === "GIAM10P") {
        discount = Math.round(total * 0.10);
        text = "Giảm 10%";
    } else if (code === "GIAM50K") {
        discount = 50000;
        text = "Giảm 50.000đ";
    } else {
        text = "Mã không hợp lệ";
    }
    return {discount, text};
}
window.renderCartFromExternal = renderCartFromExternal;