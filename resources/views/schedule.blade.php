<!DOCTYPE html>
<html lang="en">

<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<meta http-equiv="X-UA-Compatible" content="ie=edge">
	<title>Schedule</title>

	<!-- Bootstrap CSS -->
	<link rel="stylesheet"
		href="https://cdn.jsdelivr.net/npm/bootstrap@4.0.0/dist/css/bootstrap.min.css"
		integrity="sha384-Gn5384xqQ1aoWXA+058RXPxPg6fy4IWvTNh0E263XmFcJlSAwiGgFAW/dAiS6JXm"
		crossorigin="anonymous">

	<!-- DataTables CSS -->
	<link rel="stylesheet"
		href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap4.min.css">

	<style>
		html,
		body {
			height: 100%;
			width: 100%;
			margin: 0;
			padding: 0;
			overflow-x: hidden;
			/* hilangkan scroll horizontal */
			background-color: #f8f9fa;
		}

		/* Sidebar */
		#sidebar {
			min-height: 100vh;
			background: #343a40;
			color: #fff;
			transition: all 0.3s;
		}

		#sidebar .nav-link {
			color: #ddd;
			padding: 12px 20px;
		}

		#sidebar .nav-link:hover {
			background-color: #495057;
			color: #fff;
			text-decoration: none;
		}

		#sidebar .nav-link.active {
			background-color: #007bff;
			color: #fff;
		}

		/* Topbar */
		.navbar {
			background: #f8f9fa;
		}

		/* Content area */
		#content {
			padding: 20px;
		}

		/* Collapse effect */
		#sidebarCollapse {
			cursor: pointer;
		}

		@media (max-width: 768px) {
			#sidebar {
				position: fixed;
				left: -250px;
				width: 250px;
			}

			#sidebar.active {
				left: 0;
			}
		}

		.container-fluid {
			height: 100vh;
			/* penuh layar */
			display: flex;
			flex-direction: column;
		}

		.table-container {
			flex: 1;
			/* isi penuh sisa layar */
			overflow-y: auto;
			/* bisa scroll vertikal */
			padding: 1rem;
		}

		table.dataTable {
			width: 100% !important;
		}
	</style>
</head>

<body>

	<div class="container-fluid">
		<!-- Navbar -->
		<div class="w-100 d-flex flex-row gap-2">

			<div class="w-100 d-flex flex-column">
				<div class="w-100 d-flex justify-content-between align-items-center p-3">
					<p>djskadjsak</p>
					<span>aslkdsdslsdlk</span>
				</div>
				<div class="w-100 d-flex flex-row border p-2 shadow">
					<div class="table-container mt-2 rounded bg-white shadow-sm">
						<table class="table-striped table-bordered table" id="example">
							<thead class="thead-dark">
								<tr>
									<th>#</th>
									<th>Nama</th>
									<th>Ruangan</th>
									<th>Kode Equipment</th>
									<th>Kode AC</th>
									<th>Start Date</th>
									<th>End Date</th>
									<th>Interval</th>
									<th>Action</th>
								</tr>
							</thead>
						</table>
					</div>
				</div>
			</div>
		</div>
		<!-- Konten tabel -->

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

			$('#sidebarCollapse').on('click', function() {
				$('#sidebar').toggleClass('active');
			});

			$('#example').DataTable({
				ajax: {
					url: "{{ route('schedule.data') }}",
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
		});
	</script>

</body>

</html>
