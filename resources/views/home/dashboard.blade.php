<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">

	<title>Trezo - Laravel Admin Dashboard Template</title>
	<!-- Styles -->
	@include('partials.styles')
</head>

<body class="boxed-size">
	@include('partials.sidebar')

	<div class="container-fluid">
		<div class="main-content d-flex flex-column">
			<!-- Start Header Area -->
			@include('partials.header')
			<!-- End Header Area -->

			<div class="main-content-container overflow-hidden">
				<div class="row">
					<div class="col-xxl-8">
						<div class="card custom-shadow rounded-3 bg-white border mb-4">
							<div class="custom-padding-30">
								<div class="d-flex justify-content-between align-items-center flex-wrap gap-3 pb-4">
									<h3 class="mb-0 fw-semibold">Overview</h3>
								</div>
								<div class="row justify-content-center">
									<div class="col-md-4 col-sm-6">
										<div class="card bg-primary border-0 rounded-3 p-4 mb-4">
											<div class="d-flex align-items-center mb-3">
												<div class="flex-grow-1 me-3">
													<span class="fs-21 text-border-color d-block mb-1">Total Category</span>
													<h3 class="fs-20 fw-medium text-white">{{$totalcategory}}</h3>
												</div>
											</div>
										</div>
									</div>

									<div class="col-md-4 col-sm-6">
										<div class="card bg-primary border-0 rounded-3 p-4 mb-4">
											<div class="d-flex align-items-center mb-3">
												<div class="flex-grow-1 me-3">
													<span class="fs-21 text-border-color d-block mb-1">Total Sub Category</span>
													<h3 class="fs-20 fw-medium text-white">{{$totalsubcategory}}</h3>
												</div>
											</div>
										</div>
									</div>
									<div class="col-md-4 col-sm-6">
										<div class="card bg-primary border-0 rounded-3 p-4 mb-4">
											<div class="d-flex align-items-center mb-3">
												<div class="flex-grow-1 me-3">
													<span class="fs-21 text-border-color d-block mb-1">Total Sub SubCategory</span>
													<h3 class="fs-20 fw-medium text-white">{{$totalsubsubcategory}}</h3>
												</div>
											</div>
										</div>
									</div>
								</div>

								<div style="margin: -24px -10px -26px -18px;">
									<div id="call_overview"></div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
			<div class="flex-grow-1"></div>

			<!-- Start Footer Area -->
			@include('partials.footer')
			<!-- End Footer Area -->
		</div>
	</div>
	@include('partials.theme_settings')
	@include('partials.scripts')
</body>

</html>