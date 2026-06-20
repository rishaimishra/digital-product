<!DOCTYPE html>
<html lang="en">
<head>
  <title>Affiliate Member</title>
  @include('includes.style')
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/jquery.dataTables.min.css">
  <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.4.2/css/buttons.dataTables.min.css">
</head>

<body data-pc-theme="light">

@include('includes.sidebar')

<div class="pc-container">
<div class="pc-content">

<div class="page-header">
<div class="page-block">
<div class="row">
<div class="col-md-12">
<h5>Affiliate Member</h5>
</div>
</div>
</div>
</div>

@include('includes.message')

<div class="card">
<div class="card-header d-flex justify-content-between">
<h5>Member List</h5>
<button class="btn btn-primary" onclick="addUser()">Add Member</button>
</div>

<div class="card-body">
  <div class="table-responsive">
<table class="table table-bordered" id="userTable">
<thead>
<tr>
<th>#</th>
<th>Name</th>
<th>Email</th>
<th>Phone</th>
<th>Pincode</th>
<th>Status</th>
<th>Action</th>
</tr>
</thead>

<tbody>
@foreach($users as $key => $user)
<tr>
<td>{{ $key+1 }}</td>
<td>{{ $user->name }}</td>
<td>{{ $user->email }}</td>
<td>{{ $user->phone }}</td>
<td>{{ $user->pincode }}</td>
<td>@if(@$user->status=="A") Active @else Inactive @endif</td>
<td>
<button class="btn btn-info btn-sm" onclick="editUser({{ $user->id }})">Edit</button>
<a href="{{ route('manage.users.delete',$user->id) }}"
 class="btn btn-danger btn-sm"
 onclick="return confirm('Delete user?')">Delete</a>
</td>
</tr>
@endforeach
</tbody>
</table>
</div>
</div>
</div>

</div>
</div>

<!-- Modal -->
<div class="modal fade" id="userModal">
<div class="modal-dialog">
<form method="POST" id="userForm">
@csrf
<div class="modal-content">
<div class="modal-header">
<h5 id="userModalLabel">Add Member</h5>
<button type="button" class="btn-close" data-bs-dismiss="modal"></button>
</div>

<div class="modal-body">
<input type="hidden" id="user_id">

<div class="form-group">
<label>Name *</label>
<input type="text" name="name" id="name" class="form-control" required>
</div>

<div class="form-group">
<label>Email *</label>
<input type="email" name="email" id="email" class="form-control" required>
</div>

<div class="form-group">
<label>Phone</label>
<input type="text" name="phone" id="phone" class="form-control">
</div>

<div class="form-group">
<label>Address</label>
<textarea name="address" id="address" class="form-control"></textarea>
</div>

<div class="form-group">
<label>Pincode</label>
<input type="text" name="pincode" id="pincode" class="form-control">
</div>

<div class="form-group">
<label>Status</label>
<select class="form-control" id="status" name="status">
  <option value="A">Active</option>
  <option value="I">Inactive</option>
</select>
</div>

<div class="form-group">
<label>Password</label>
<input type="password" name="password" id="password" class="form-control">
</div>

</div>

<div class="modal-footer">
<button type="submit" class="btn btn-primary">Save</button>
</div>
</div>
</form>
</div>
</div>

@include('includes.script')

<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>

<script>
$('#userTable').DataTable();

function addUser(){
$('#userForm').attr('action','{{ route("manage.users.save") }}');
$('#userForm')[0].reset();
$('#userModalLabel').text('Add Member');
$('#userModal').modal('show');
}

function editUser(id){
$.get('{{ route("manage.users.edit",":id") }}'.replace(':id',id), function(data){
$('#userForm').attr('action','{{ route("manage.users.update",":id") }}'.replace(':id',id));
$('#userModalLabel').text('Edit Member');
$('#name').val(data.name);
$('#email').val(data.email);
$('#phone').val(data.phone);
$('#address').val(data.address);
$('#pincode').val(data.pincode);
$('#status').val(data.status);
$('#password').val('');
$('#userModal').modal('show');
});
}
</script>

</body>
</html>
