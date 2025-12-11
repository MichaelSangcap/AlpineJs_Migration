<?php
require "db.php";
requireLogin();
$u = user();

// Fetch products
$products = $pdo->query("SELECT * FROM products ORDER BY id DESC")->fetchAll();
?>
<!DOCTYPE html>
<html>
<head>
<title>POS System (Alpine.js Version)</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">

<style>
.product-card img { height:140px; object-fit:cover; width:100%; border-radius:7px; }
.order-box { background:#fff; border-radius:10px; padding:15px; }
body { background:#f7f7f7; }
</style>

<!-- Alpine.js -->
<script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js" defer></script>

</head>
<body>

<!-- Alpine.js Application Wrapper -->
<div x-data="posApp()">

<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
  <div class="container-fluid">
    <a class="navbar-brand">Order Management</a>
    <div class="d-flex">

      <?php if($u["role"]=="superadmin"): ?>
      <a class="btn btn-warning me-2" href="users.php">Users</a>
      <?php endif; ?>

      <a class="btn btn-info me-2" href="products.php">Products</a>
      <a class="btn btn-primary me-2" href="reports.php">Reports</a>
      <a class="btn btn-danger" href="logout.php">Logout</a>
    </div>
  </div>
</nav>

<div class="container mt-3">
<div class="row">

<!-- Products -->
<div class="col-md-9">
  <div class="row">

    <?php foreach($products as $p): ?>
    <div class="col-md-3 mb-3">
      <div class="product-card bg-white p-2 border rounded">

        <img src="assets/uploads/<?= $p['image'] ?: 'noimage.jpg' ?>">

        <h6 class="mt-2"><?= htmlspecialchars($p["name"]) ?></h6>
        <p><strong><?= number_format($p["price"],2) ?> PHP</strong></p>

        <!-- Quantity -->
        <input type="number" min="1" value="1"
               class="form-control mb-2"
               x-ref="qty<?= $p['id'] ?>">

        <!-- Add to Cart -->
        <button
            class="btn btn-sm btn-success w-100"
            @click="add(<?= $p['id'] ?>,
                         '<?= htmlspecialchars($p['name']) ?>',
                         <?= $p['price'] ?>,
                         $refs.qty<?= $p['id'] ?>.value)">
          Add
        </button>

      </div>
    </div>
    <?php endforeach; ?>

  </div>
</div>


<!-- Cart -->
<div class="col-md-3">
  <div class="order-box shadow-sm">

    <h5>Order</h5>
    <hr>

    <!-- Cart Items -->
    <div>
        <template x-if="cart.length === 0">
            <i>No items</i>
        </template>

        <template x-for="(item, i) in cart" :key="i">
            <div class="border-bottom pb-2 mb-2">
                <strong x-text="item.name"></strong><br>

                <span x-text="item.qty"></span> x 
                <span x-text="item.price"></span> =
                <b x-text="(item.qty * item.price).toFixed(2)"></b>

                <div class="mt-1">
                    <button class="btn btn-sm btn-secondary" @click="minus(i)">-</button>
                    <button class="btn btn-sm btn-secondary" @click="plus(i)">+</button>
                    <button class="btn btn-sm btn-danger" @click="remove(i)">X</button>
                </div>
            </div>
        </template>
    </div>

    <!-- Total -->
    <h5 class="mt-3">
        Total: <span x-text="total.toFixed(2)"></span> PHP
    </h5>

    <!-- Cash Input -->
    <input class="form-control mt-2"
           type="number"
           placeholder="Cash"
           x-model="cash">

    <!-- Pay Button -->
    <button class="btn btn-success mt-2 w-100"
            @click="pay()">
      Pay
    </button>

  </div>
</div>

</div>
</div>

</div> <!-- END OF ALPINE JS APP -->


<!-- Alpine.js Cart Logic -->
<script>
function posApp() {
    return {
        cart: [],
        cash: null,

        add(id, name, price, qty) {
            qty = parseInt(qty);
            let item = this.cart.find(i => i.id === id);

            if (item) {
                item.qty += qty;
            } else {
                this.cart.push({ id, name, price, qty });
            }
        },

        plus(i) {
            this.cart[i].qty++;
        },

        minus(i) {
            if (this.cart[i].qty > 1) {
                this.cart[i].qty--;
            }
        },

        remove(i) {
            this.cart.splice(i, 1);
        },

        get total() {
            return this.cart.reduce((sum, item) =>
                sum + item.qty * item.price, 0
            );
        },

        pay() {
            if (!this.cash || this.cash < this.total) {
                alert("Not enough cash");
                return;
            }

            fetch("save_order.php", {
                method: "POST",
                headers: { "Content-Type": "application/x-www-form-urlencoded" },
                body: new URLSearchParams({
                    cart: JSON.stringify(this.cart),
                    cash: this.cash
                })
            })
            .then(res => res.text())
            .then(msg => {
                alert(msg);
                this.cart = [];
                this.cash = null;
            });
        }
    }
}
</script>

</body>
</html>
