<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Register Car Plate</title>
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600&display=swap" rel="stylesheet">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <style>
    body { font-family: 'Poppins', sans-serif; background-color: #f8fafc; }
    .card { border-radius: 1rem; }
    h2 { font-weight: 600; }
  </style>
</head>
<body class="container py-4">

  <h2 class="mb-4 text-center">Register Car Plate</h2>

  <!-- Form -->
  <div class="card p-4 shadow mb-4">
    <h5 id="form-title">Add New Car Plate</h5>
    <form id="carForm">
      <input type="hidden" id="carId">
      <div class="mb-3">
        <label class="form-label">Plate Number</label>
        <input type="text" id="plate_number" class="form-control" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Owner Name</label>
        <input type="text" id="owner_name" class="form-control" required>
      </div>
      <div class="mb-3">
        <label class="form-label">Car Model</label>
        <input type="text" id="car_model" class="form-control" required>
      </div>
      <button type="submit" class="btn btn-success">Save</button>
      <button type="button" onclick="resetForm()" class="btn btn-secondary">Cancel</button>
    </form>
  </div>

  <!-- Table -->
  <div class="card p-4 shadow">
    <h5 class="mb-3">Car Plates</h5>
    <table class="table table-striped" id="carTable">
      <thead>
        <tr>
          <th>ID</th>
          <th>Plate</th>
          <th>Owner</th>
          <th>Model</th>
          <th>Actions</th>
        </tr>
      </thead>
      <tbody></tbody>
    </table>
  </div>

<script>
const apiUrl = "/carplates"; // Laravel route
let editingId = null;

// CSRF token for Laravel
function getCsrfToken() {
  return document.querySelector('meta[name="csrf-token"]').getAttribute('content');
}

// Render table
async function renderTable() {
  const res = await fetch(apiUrl);
  const cars = await res.json();

  const tbody = document.querySelector("#carTable tbody");
  tbody.innerHTML = "";
  cars.forEach((car) => {
    tbody.innerHTML += `
      <tr>
        <td>${car.id}</td>
        <td>${car.plate_number}</td>
        <td>${car.owner_name}</td>
        <td>${car.car_model}</td>
        <td>
          <button class="btn btn-warning btn-sm" onclick="editCar(${car.id}, '${car.plate_number}', '${car.owner_name}', '${car.car_model}')">Edit</button>
          <button class="btn btn-danger btn-sm" onclick="deleteCar(${car.id})">Delete</button>
        </td>
      </tr>
    `;
  });
}

// Add or Update
document.getElementById("carForm").addEventListener("submit", async function(e){
  e.preventDefault();

  const plate_number = document.getElementById("plate_number").value.trim();
  const owner_name = document.getElementById("owner_name").value.trim();
  const car_model = document.getElementById("car_model").value.trim();

  if(editingId === null){
    await fetch(apiUrl, {
      method: "POST",
      headers: { "Content-Type": "application/json", "X-CSRF-TOKEN": getCsrfToken() },
      body: JSON.stringify({ plate_number, owner_name, car_model })
    });
  } else {
    await fetch(`${apiUrl}/${editingId}`, {
      method: "PUT",
      headers: { "Content-Type": "application/json", "X-CSRF-TOKEN": getCsrfToken() },
      body: JSON.stringify({ plate_number, owner_name, car_model })
    });
    editingId = null;
    document.getElementById("form-title").innerText = "Add New Car Plate";
  }

  renderTable();
  resetForm();
});

// Edit
function editCar(id, plate, owner, model){
  document.getElementById("plate_number").value = plate;
  document.getElementById("owner_name").value = owner;
  document.getElementById("car_model").value = model;
  editingId = id;
  document.getElementById("form-title").innerText = "Edit Car Plate";
}

// Delete
async function deleteCar(id){
  if(confirm("Are you sure to delete this car plate?")){
    await fetch(`${apiUrl}/${id}`, {
      method: "DELETE",
      headers: { "X-CSRF-TOKEN": getCsrfToken() }
    });
    renderTable();
  }
}

// Reset form
function resetForm(){
  document.getElementById("carForm").reset();
  editingId = null;
  document.getElementById("form-title").innerText = "Add New Car Plate";
}

renderTable();
</script>
</body>
</html>
