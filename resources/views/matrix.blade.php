<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta http-equiv="X-UA-Compatible" content="ie=edge">

	<!-- Bootstrap CSS -->
	<link rel="stylesheet"
		href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css"
		integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm"
		crossorigin="anonymous">

	<!-- DataTables CSS -->
	<link rel="stylesheet"
		href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap4.min.css">
	<title>Document</title>
</head>

<body>
	<div class="container-fluid d-flex flex-column gap-2">
		<div class="w-100 d-flex justify-content-between gap-2 p-1">
			<div class="w-40 p-1">
				<div class="w-100 d-flex justify-content-start d-flex flex-column">
					<div class="w-auto">
						<h1>Daftar User</h1>
					</div>
					<div class="w-100 justify-content-start d-flex">
						<table class="matrix-user" id="matrixUser">
							<thead>
								<tr>
									<th>#</th>
									<th>user</th>
									<th>ruangan</th>
								</tr>
							</thead>
						</table>
					</div>
				</div>
			</div>
			<div class="w-40 p-1">
				<div class="w-100 d-flex justify-content-start d-flex flex-column">
					<div class="w-auto">
						<h1>Daftar User</h1>
					</div>
					<div class="w-100 justify-content-start d-flex">
						<table class="daftar_ruangan">
							<thead>
								<tr>
									<th>#</th>
									<th>user</th>
									<th>ruangan</th>
								</tr>
							</thead>
						</table>
					</div>
				</div>
			</div>
		</div>
		<div class="w-100 d-flex justify-content-start">
			<div class="w-100 d-flex justify-content-start d-flex flex-column">
				<div class="w-auto">
					<h1>Daftar User</h1>
				</div>
				<div class="w-100 justify-content-start d-flex">
					<table class="daftar_ruangan">
						<thead>
							<tr>
								<th>#</th>
								<th>user</th>
								<th>ruangan</th>
							</tr>
						</thead>
					</table>
				</div>
			</div>
		</div>
	</div>

	<!-- JS -->
	<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
	<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
	<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap4.min.js"></script>
	<script src="https://cdn.jsdelivr.net/npm/popper.js@1.12.9/dist/umd/popper.min.js"
		integrity="sha384-ApNbgh9B+Y1QKtv3Rn7W3mgPxhU9K/ScQsAP7hUibX39j7fakFPskvXusvfa0b4Q"
		crossorigin="anonymous"></script>
	<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/js/bootstrap.min.js"
		integrity="sha384-JZR6Spejh4U02d8jOt6vLEHfe/JQGiRRSQQxSfFWpi1MquVdAyjUar5+76PVCmYl"
		crossorigin="anonymous"></script>
	<script>
		$(document).ready(function() {

			$('#matrixUser').DataTable({
				ajax: {
					url: "{{ route('matrix.data') }}",
					type: "GET",
					dataSrc: "data"
				},
				columns: [{
						data: null,
						render: function(data, type, row, meta) {
							return meta.row + 1;
						}
					},
					{
						data: "nama"
					},
					{
						data: "ruangan"
					},
					{
						data: "kode_equipment"
					},
					{
						data: "kode_ac"
					},
					{
						data: "start_date"
					},
					{
						data: "end_date"
					},
					{
						data: "interval"
					},
					{
						data: null,
						render: function() {
							return `<button class="btn btn-sm btn-primary">Detail</button>`;
						}
					}
				]
			});
		})
	</script>
</body>

</html>
