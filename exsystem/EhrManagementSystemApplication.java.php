<body>
<div class="container">
    <h1>Insert Record</h1>
    <form method="post" action="insert.php">
        <label for="entity">Select Entity:</label>
        <select id="entity" name="entity" onchange="showForm(this.value)">
            <option value="personal_info">Personal Information</option>
            <option value="intv">Interview</option>
            <option value="illmed">Illness with Medication</option>
        </select>
        <div id="formContainer">
            <!-- Forms will be dynamically loaded here -->
        </div>
        <button type="submit">Submit</button>
    </form>
</div>

<script>
function showForm(entity) {
    const formContainer = document.getElementById('formContainer');
    let formHTML = '';

    if (entity === 'personal_info') {
        formHTML = `
            <label for="FullName">Full Name:</label>
            <input type="text" id="FullName" name="FullName" required>
            <label for="code">Code:</label>
            <input type="text" id="code" name="code" required>
            <label for="quantity">Quantity:</label>
            <input type="number" id="quantity" name="quantity" required>
            <label for="buying_price">Buying Price:</label>
            <input type="number" id="buying_price" name="buying_price" required>
            <label for="selling_price">Selling Price:</label>
            <input type="number" id="selling_price" name="selling_price" required>
            <label for="quantity_alert">Quantity Alert:</label>
            <input type="number" id="quantity_alert" name="quantity_alert" required>
            <label for="tax">Tax:</label>
            <input type="number" id="tax" name="tax" required>
            <label for="category_id">Category ID:</label>
            <input type="number" id="category_id" name="category_id" required>
            <label for="unit_status">Unit Status:</label>
            <input type="text" id="unit_status" name="unit_status" required>
        `;
    } else if (entity === 'orders') {
        formHTML = `
            <label for="customer_id">Customer ID:</label>
            <input type="number" id="customer_id" name="customer_id" required>
            <label for="order_date">Order Date:</label>
            <input type="date" id="order_date" name="order_date" required>
            <label for="order_status">Order Status:</label>
            <input type="text" id="order_status" name="order_status" required>
            <label for="total_products">Total Products:</label>
            <input type="number" id="total_products" name="total_products" required>
            <label for="sub_total">Sub Total:</label>
            <input type="number" id="sub_total" name="sub_total" required>
            <label for="vat">Vat:</label>
            <input type="number" id="vat" name="vat" required>
            <label for="total">Total:</label>
            <input type="number" id="total" name="total" required>
            <label for="invoice_no">Invoice No.:</label>
            <input type="text" id="invoice_no" name="invoice_no" required>
            <label for="payment_type">Payment Type:</label>
            <input type="text" id="payment_type" name="payment_type" required>
            <label for="cash">Cash:</label>
            <input type="number" id="cash" name="cash" required>
            <label for="exchange">Exchange:</label>
            <input type="number" id="exchange" name="exchange" required>
            <label for="status">Status:</label>
            <input type="text" id="status" name="status" required>
        `;
    } else if (entity === 'order_details') {
        formHTML = `
            <label for="order_id">Order ID:</label>
            <input type="number" id="order_id" name="order_id" required>
            <label for="products_id">Products ID:</label>
            <input type="number" id="products_id" name="products_id" required>
            <label for="quantity">Quantity:</label>
            <input type="number" id="quantity" name="quantity" required>
            <label for="unit_cost">Unit Cost:</label>
            <input type="number" id="unit_cost" name="unit_cost" required>
            <label for="total">Total:</label>
            <input type="number" id="total" name="total" required>
            <label for="status">Status:</label>
            <input type="text" id="status" name="status" required>
        `;
    } else if (entity === 'customer') {
        formHTML = `
            <label for="name">Name:</label>
            <input type="text" id="name" name="name" required>
            <label for="email">Email:</label>
            <input type="email" id="email" name="email" required>
            <label for="phone">Phone:</label>
            <input type="text" id="phone" name="phone" required>
            <label for="address">Address:</label>
            <input type="text" id="address" name="address" required>
            <label for="status">Status:</label>
            <input type="text" id="status" name="status" required>
        `;
    } else if (entity === 'categories') {
        formHTML = `
            <label for="name">Name:</label>
            <input type="text" id="name" name="name" required>
            <label for="description">Description:</label>
            <input type="text" id="description" name="description" required>
            <label for="status">Status:</label>
            <input type="text" id="status" name="status" required>
        `;
    }

    formContainer.innerHTML = formHTML;
}
</script>
</body>