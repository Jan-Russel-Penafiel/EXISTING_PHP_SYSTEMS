<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="style.css">
    <title>CRUD Application</title>
</head>
<body>
    <div class="container">
        <h1>User Management</h1>
        <form id="userForm" method="POST" action="app1.php">
            <input type="hidden" id="id" name="id">
            <input type="text" id="name" name="name" placeholder="Enter Name" required>
            <button type="submit">Add User</button>
        </form>
        <ul id="userList"></ul>
    </div>
    <script>
        // User class encapsulating user properties and methods
        class User {
            constructor(id, name) {
                this.id = id;
                this.name = name;
            }
        }

        // UserManager class to handle CRUD operations
        class UserManager {
            constructor(users = []) {
                this.users = users; // Initialize with provided users
                this.displayUsers(); // Display users on initialization
            }

            // Create: Add a new user
            addUser(user) {
                this.users.push(user);
                this.displayUsers();
            }

            // Read: Display all users
            displayUsers() {
                const userList = document.getElementById('userList');
                userList.innerHTML = ''; // Clear the current list
                this.users.forEach(user => {
                    const li = document.createElement('li');
                    li.innerHTML = `${user.name} <button onclick="userManager.editUser(${user.id})">Edit</button> <button onclick="userManager.deleteUser(${user.id})">Delete</button>`;
                    userList.appendChild(li);
                });
            }

            // Update: Edit an existing user
            editUser(id) {
                const user = this.users.find(u => u.id === id);
                if (user) {
                    document.getElementById('id').value = user.id;
                    document.getElementById('name').value = user.name;
                }
            }

            // Delete: Remove a user
            deleteUser(id) {
                this.users = this.users.filter(user => user.id !== id);
                this.displayUsers();
            }

            // Save method to handle adding or updating a user
            saveUser() {
                const userId = parseInt(document.getElementById('id').value);
                const userName = document.getElementById('name').value;

                if (userId) {
                    const userIndex = this.users.findIndex(u => u.id === userId);
                    this.users[userIndex].name = userName; // Update user
                } else {
                    const newUser = new User(this.users.length + 1, userName); // Create new user
                    this.addUser(newUser);
                }

                document.getElementById('userForm').reset(); // Reset the form
            }
        }

        // Load existing users from PHP session data into JavaScript
        const usersFromPHP = <?php echo json_encode($_SESSION['users'] ?? []); ?>;
        const userManager = new UserManager(usersFromPHP.map(user => new User(user.id, user.name)));

        // Form submit event handler
        document.getElementById('userForm').addEventListener('submit', function(event) {
            event.preventDefault();
            userManager.saveUser();
        });

        // Initial display of users
        userManager.displayUsers();

    </script>
</body>
</html>
