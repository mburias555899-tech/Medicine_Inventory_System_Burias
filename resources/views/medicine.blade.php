<!DOCTYPE html>
<html>
<head>
    <title>Medicine Products</title>

    <style>
        body {
            margin: 0;
            font-family: Arial, sans-serif;
            background: #f3f4f6;
        }

        .wrapper {
            display: flex;
            min-height: 100vh;
        }

        /* SIDEBAR */
        .sidebar {
            width: 260px;
            background: #0f172a;
            color: white;
            padding: 20px;
        }

        .sidebar h2 {
            margin-bottom: 20px;
        }

        .menu a {
            display: block;
            padding: 12px;
            margin: 5px 0;
            color: white;
            text-decoration: none;
            border-radius: 6px;
        }

        .menu a:hover {
            background: #1e293b;
        }

        .active {
            background: #16a34a;
        }

        /* CONTENT */
        .content {
            flex: 1;
            padding: 25px;
        }

        .header {
            display: flex;
            justify-content: space-between;
            align-items: center;
        }

        .btn {
            padding: 10px 14px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            color: white;
            text-decoration: none;
        }

        .btn-add {
            background: #16a34a;
        }

        .btn-view {
            background: #2563eb;
        }

        .btn-edit {
            background: #f59e0b;
        }

        .btn-delete {
            background: #ef4444;
        }

        table {
            width: 100%;
            margin-top: 20px;
            border-collapse: collapse;
            background: white;
            border-radius: 8px;
            overflow: hidden;
        }

        th, td {
            padding: 12px;
            border-bottom: 1px solid #ddd;
            text-align: center;
        }

        th {
            background: #f1f5f9;
        }

        /* MODAL */
        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(0,0,0,0.5);
            justify-content: center;
            align-items: center;
        }

        .modal-content {
            background: white;
            padding: 20px;
            width: 420px;
            border-radius: 10px;
        }

        input,
        select,
        textarea {
            width: 100%;
            padding: 10px;
            margin: 8px 0;
            box-sizing: border-box;
        }

        textarea {
            resize: none;
        }

        .close {
            float: right;
            cursor: pointer;
            font-size: 22px;
        }

        .logout-btn {
            width: 100%;
            border: none;
            padding: 12px;
            border-radius: 6px;
            cursor: pointer;
            background: #dc2626;
            color: white;
            margin-top: 10px;
        }

        .logout-btn:hover {
            background: #b91c1c;
        }
    </style>
</head>

<body>

<x-app-layout>

<div class="wrapper">

    <!-- SIDEBAR -->
    <div class="sidebar">

        <h2>Medicine Inventory</h2>

        <div class="menu">

            <a href="{{ route('dashboard') }}">
                Dashboard
            </a>

            <a class="active"
               href="{{ route('medicines.index') }}">
                Medicines
            </a>

            <a href="{{ route('reports.index') }}">
                Reports
            </a>

            <form method="POST"
                  action="{{ route('logout') }}">
                @csrf

                <button type="submit"
                        class="logout-btn">
                    Logout
                </button>
            </form>

        </div>
    </div>

    <!-- CONTENT -->
    <div class="content">

        <div class="header">

            <h2>Medicine Inventory</h2>

            <button class="btn btn-add"
                    onclick="openAddModal()">
                + Add Medicine
            </button>

        </div>

        <table>

            <tr>
                <th>Medicine Name</th>
                <th>Generic Name</th>
                <th>Category</th>
                <th>Quantity</th>
                <th>Expiration Date</th>
                <th>Price</th>
                <th>Expiration Status</th>
                <th>Actions</th>
            </tr>

            @foreach($medicines as $medicine)

            <tr>

                <td>{{ $medicine->medicine_name }}</td>
                <td>{{ $medicine->generic_name }}</td>
                <td>{{ $medicine->category }}</td>
                <td>₱{{ $medicine->quantity }}</td>
                <td>{{ $medicine->expiration_date }}</td>
                <td>{{ $medicine->price }}</td>
                <td>
                    {{ $medicine->expiration_status == 1 ? 'Not Expired/Valid' : ($medicine->expiration_status == 0 ? 'Expired' : 'Near Expiry') }}
                </td>

                <td>

                    <!-- VIEW -->
                    <button class="btn btn-view"
                        onclick="openViewModal(
                            '{{ $medicine->medicine_name }}',
                            '{{ $medicine->generic_name }}',
                            '{{ $medicine->category }}',
                            '{{ $medicine->price }}',
                            '{{ $medicine->quantity }}',
                            '{{ $medicine->expiration_date }}',
                            '{{ $medicine->expiration_status  }}'
                        )">
                        View
                    </button>

                    <!-- EDIT -->
                    <button class="btn btn-edit"
                        onclick="openEditModal(
                            '{{ $medicine->id }}',
                            '{{ $medicine->medicine_name }}',
                            '{{ $medicine->generic_name }}',
                            '{{ $medicine->category }}',
                            '{{ $medicine->price }}',
                            '{{ $medicine->quantity }}',
                            '{{ $medicine->expiration_date }}',
                            '{{ $medicine->expiration_status }}'
                        )">
                        Edit
                    </button>

                    <!-- DELETE -->
                    <form method="POST"
                        action="{{ route('medicines.destroy', $medicine->id) }}"
                        style="display:inline;">

                        @csrf
                        @method('DELETE')

                        <button class="btn btn-delete"
                            onclick="return confirm('Delete this medicine?')">
                            Delete
                        </button>

                    </form>

                </td>

            </tr>

            @endforeach

        </table>

    </div>
</div>

<!-- ADD MODAL -->
<div class="modal" id="addModal">

    <div class="modal-content">

        <span class="close"
              onclick="closeAddModal()">
              &times;
        </span>

        <h3>Add Medicine</h3>

        <form method="POST"
              action="{{ route('medicines.store') }}">

            @csrf

            <input type="text"
                   name="medicine_name"
                   placeholder="Medicine Name"
                   required>

            <input type="text"
                   name="generic_name"
                   placeholder="Generic Name"
                   required>

            <input type="text"
                   name="category"
                   placeholder="Category"
                   required>

            <input type="number"
                   step="0.01"
                   name="price"
                   placeholder="Price"
                   required>

            <input type="number"
                   name="quantity"
                   placeholder="Quantity"
                   required>

            <input type="date"
                   name="expiration_date"
                   placeholder="Expiration Date"
                   required>

            <input type="text"
                   name="status"
                   placeholder="Expiration Status"
                   required>       
            <select name="expiration_status" id="add_expiration_status" required>
                <option value="1">Not Expired</option>
                <option value="0">Expired</option>
                <option value="2">Near Expiry</option>
            </select>

            <button class="btn btn-add"
                    type="submit">
                Save Medicine
            </button>

        </form>

    </div>
</div>

<!-- EDIT MODAL -->
<div class="modal" id="editModal">

    <div class="modal-content">

        <span class="close"
              onclick="closeEditModal()">
              &times;
        </span>

        <h3>Edit Medicine</h3>

        <form id="editForm"
              method="POST">

            @csrf
            @method('PUT')

            <input type="text"
                   name="medicine_name"
                   id="edit_name"
                   required>

            <input type="text"
                   name="generic_name"
                   id="edit_generic_name"
                   required>

            <input type="text"
                   name="category"
                   id="edit_category"
                   required>
            
            <input type="number"
                   name="quantity"
                   id="edit_stock"
                   required>

            <input type="number"
                   step="0.01"
                   name="price"
                   id="edit_price"
                   required>

            <input type="number"
                   name="quantity"
                   id="edit_stock"
                   required>

            <input type="date"
                   name="expiration_date"
                   id="edit_expiration_date"
                   placeholder="Expiration Date"
                   required>


            <input type="text"
                   name="status"
                   id="edit_status"
                   placeholder="Expiration Status"
                   required>       
            <select name="expiration_status" id="edit_expiration_status" required>
                <option value="1">Not Expired</option>
                <option value="0">Expired</option>
                <option value="2">Near Expiry</option>
            </select>

            <button class="btn btn-add"
                    type="submit">
                Update Medicine
            </button>

        </form>

    </div>
</div>

<!-- VIEW MODAL -->
<div class="modal" id="viewModal">

    <div class="modal-content">

        <span class="close"
              onclick="closeViewModal()">
              &times;
        </span>

        <h3>Medicine Details</h3>

        <p><strong>Medicine Name:</strong> <span id="view_name"></span></p>
        <p><strong>Generic Name:</strong> <span id="view_generic_name"></span></p>
        <p><strong>Category:</strong> <span id="view_category"></span></p>
        <p><strong>Quantity:</strong> <span id="view_quantity"></span></p>
        <p><strong>Expiration Date:</strong> <span id="view_expiration_date"></span></p>
        <p><strong>Price:</strong> ₱<span id="view_price"></span></p>
        <p><strong>Status:</strong> <span id="view_expiration_status"></span></p>

    </div>
</div>

</x-app-layout>

<script>

function openAddModal() {
    document.getElementById('addModal').style.display = 'flex';
}

function closeAddModal() {
    document.getElementById('addModal').style.display = 'none';
}

function openEditModal(
    medicine_name,
    generic_name,
    category,
    quantity,
    expiration_date,
    price,
    expiration_status,
) {

    document.getElementById('editModal').style.display = 'flex';

    document.getElementById('edit_medicine_name').value = medicine_name;
    document.getElementById('edit_generic_name').value = generic_name;
    document.getElementById('edit_category').value = category;
    document.getElementById('edit_quantity').value = quantity;
    document.getElementById('edit_expiration_date').value = expiration_date;
    document.getElementById('edit_price').value = price;
    document.getElementById('edit_expiration_status').value = expiration_status;

    document.getElementById('editForm').action =
        "/medicines/" + id;
}

function closeEditModal() {
    document.getElementById('editModal').style.display = 'none';
}

function openViewModal(
    medicine_name,
    generic_name,
    category,
    quantity,
    expiration_date,
    price,
    expiration_status,
) {
    document.getElementById('viewModal').style.display = 'flex';

    document.getElementById('view_name').innerText = medicine_name;
    document.getElementById('view_generic_name').innerText = generic_name;
    document.getElementById('view_category').innerText = category;
    document.getElementById('view_quantity').innerText = quantity;
    document.getElementById('view_expiration_date').innerText = expiration_date;
    document.getElementById('view_price').innerText = price;
    document.getElementById('view_expiration_status').innerText = expiration_status == 1 ? 'Not Expired/Valid' : (expiration_status == 0 ? 'Expired' : 'Near Expiry');
}

function closeViewModal() {
    document.getElementById('viewModal').style.display = 'none';
}

window.onclick = function(e) {
    if (e.target.classList.contains('modal')) {
        e.target.style.display = 'none';
    }
}

</script>

</body>
</html>