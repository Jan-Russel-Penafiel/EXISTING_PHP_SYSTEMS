<?php
include("database_connection.php");

function updateRecord($conn, $entity, $id, $data) {
    switch ($entity) {
        case 'products':
            $query = "UPDATE products SET 
                        name = ?, code = ?, quantity = ?, buying_price = ?, selling_price = ?, 
                        quantity_alert = ?, tax = ?, category_id = ?, unit_status = ? 
                      WHERE id = ?";
            $stmt = $conn->prepare($query);
            $stmt->bind_param("ssiddsdsii", $data['name'], $data['code'], $data['quantity'], $data['buying_price'], $data['selling_price'], $data['quantity_alert'], $data['tax'], $data['category_id'], $data['unit_status'], $id);
            break;

        case 'orders':
            $query = "UPDATE orders SET 
                        customer_id = ?, order_date = ?, order_status = ?, total_products = ?, 
                        sub_total = ?, vat = ?, total = ?, invoice_no = ?, payment_type = ?, 
                        cash = ?, exchange = ?, status = ? 
                      WHERE id = ?";
            $stmt = $conn->prepare($query);
            $stmt->bind_param("isssdidssdsi", $data['customer_id'], $data['order_date'], $data['order_status'], $data['total_products'], $data['sub_total'], $data['vat'], $data['total'], $data['invoice_no'], $data['payment_type'], $data['cash'], $data['exchange'], $data['status'], $id);
            break;

        case 'order_details':
            $query = "UPDATE order_details SET 
                        order_id = ?, products_id = ?, quantity = ?, unitcost = ?, total = ?, 
                        status = ? 
                      WHERE id = ?";
            $stmt = $conn->prepare($query);
            $stmt->bind_param("iiidisi", $data['order_id'], $data['products_id'], $data['quantity'], $data['unitcost'], $data['total'], $data['status'], $id);
            break;

        case 'customer':
            $query = "UPDATE customer SET 
                        name = ?, email = ?, phone = ?, address = ?, status = ? 
                      WHERE id = ?";
            $stmt = $conn->prepare($query);
            $stmt->bind_param("sssssi", $data['name'], $data['email'], $data['phone'], $data['address'], $data['status'], $id);
            break;

        case 'categories':
            $query = "UPDATE categories SET 
                        name = ?, description = ?, status = ? 
                      WHERE id = ?";
            $stmt = $conn->prepare($query);
            $stmt->bind_param("sssi", $data['name'], $data['description'], $data['status'], $id);
            break;

        default:
            return false;
    }

    return $stmt->execute();
}
?>
