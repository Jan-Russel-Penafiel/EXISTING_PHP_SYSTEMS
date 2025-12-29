<?php
// Task management handlers
function handleTaskOperations($conn) {
    // Create task
    if (isset($_POST['create_task'])) {
        try {
            $stmt = $conn->prepare("INSERT INTO tasks (employee_id, title, description, status, due_date) 
                                  VALUES (?, ?, ?, ?, ?)");
            $stmt->bind_param("issss", 
                $_POST['employee_id'],
                $_POST['title'],
                $_POST['description'],
                $_POST['status'],
                $_POST['due_date']
            );
            
            if (!$stmt->execute()) {
                throw new Exception("Error creating task: " . $stmt->error);
            }
            
            return ['success' => true, 'message' => 'Task created successfully'];
        } catch (Exception $e) {
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }

    // Update task
    if (isset($_POST['update_task'])) {
        try {
            $stmt = $conn->prepare("UPDATE tasks 
                                  SET title=?, description=?, status=?, due_date=? 
                                  WHERE id=? AND employee_id=?");
            $stmt->bind_param("ssssii",
                $_POST['title'],
                $_POST['description'],
                $_POST['status'],
                $_POST['due_date'],
                $_POST['task_id'],
                $_POST['employee_id']
            );
            
            if (!$stmt->execute()) {
                throw new Exception("Error updating task: " . $stmt->error);
            }
            
            return ['success' => true, 'message' => 'Task updated successfully'];
        } catch (Exception $e) {
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }

    // Delete task
    if (isset($_POST['delete_task'])) {
        try {
            $stmt = $conn->prepare("DELETE FROM tasks WHERE id=? AND employee_id=?");
            $stmt->bind_param("ii", $_POST['task_id'], $_POST['employee_id']);
            
            if (!$stmt->execute()) {
                throw new Exception("Error deleting task: " . $stmt->error);
            }
            
            return ['success' => true, 'message' => 'Task deleted successfully'];
        } catch (Exception $e) {
            return ['success' => false, 'error' => $e->getMessage()];
        }
    }
} 