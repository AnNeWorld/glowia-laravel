@extends('admin.app')

@section('content')

	<div class="content pb-0">

		<!-- Page Header -->
		<div class="d-flex align-items-center justify-content-between gap-2 mb-4 flex-wrap">
			<div>
				<h4 class="mb-0">Banners / Offers</h4>
				<p class="mb-0 text-muted fs-13">Upload and manage homepage banner &amp; offer images.</p>
			</div>
			<div class="gap-2 d-flex align-items-center flex-wrap">
				<a href="javascript:void(0);" class="btn btn-primary d-inline-flex align-items-center"
					data-bs-toggle="modal" data-bs-target="#addBannerModal">
					<i class="ti ti-plus me-1"></i> Add Banner
				</a>
			</div>
		</div>
		<!-- End Page Header -->

		@if(session('success'))
			<div class="alert alert-success alert-dismissible fade show" role="alert">
				{{ session('success') }}
				<button type="button" class="btn-close" data-bs-dismiss="alert"></button>
			</div>
		@endif

		<div class="row">
			<div class="col-md-12 d-flex">
				<div class="card flex-fill">
					<div class="card-body">
						<div class="table-responsive custom-table">
							<table class="table table-bordered table-nowrap align-middle">
								<thead class="table-white">
									<tr>
										<th style="width: 160px;">Preview</th>
										<th>Title</th>
										<th>Redirect Link</th>
										<th>Position</th>
										<th>Status</th>
										<th>Uploaded</th>
										<th class="text-end">Action</th>
									</tr>
								</thead>
								<tbody>
									@forelse($banners as $banner)
										<tr>
											<td>
												<img src="{{ asset('storage/' . $banner->image) }}" alt="{{ $banner->title }}"
													style="width: 120px; height: 60px; object-fit: cover; border-radius: 6px;">
											</td>
											<td>{{ $banner->title ?? '—' }}</td>
											<td>
												@if($banner->redirect_link)
													<a href="{{ $banner->redirect_link }}" target="_blank" class="text-truncate d-inline-block" style="max-width: 220px;">
														{{ $banner->redirect_link }}
													</a>
												@else
													—
												@endif
											</td>
											<td>{{ $banner->position }}</td>
											<td>
												<a href="{{ route('banner.toggle', $banner->id) }}"
													class="badge rounded-pill border-0 {{ $banner->status ? 'badge-soft-success' : 'badge-soft-secondary' }}">
													{{ $banner->status ? 'Active' : 'Inactive' }}
												</a>
											</td>
											<td>{{ $banner->created_at->format('d M Y, h:i A') }}</td>
											<td class="text-end">
												<div class="d-flex justify-content-end gap-1">
													<a href="javascript:void(0);" class="btn btn-icon btn-sm btn-outline-light"
														data-bs-toggle="modal" data-bs-target="#editBannerModal{{ $banner->id }}"
														title="Edit">
														<i class="ti ti-edit"></i>
													</a>

													<form action="{{ route('banner.destroy', $banner->id) }}" method="POST"
														onsubmit="return confirm('Delete this banner? This cannot be undone.');">
														@csrf
														@method('DELETE')
														<button type="submit" class="btn btn-icon btn-sm btn-outline-danger" title="Delete">
															<i class="ti ti-trash"></i>
														</button>
													</form>
												</div>
											</td>
										</tr>

										<!-- Edit Modal (one per banner) -->
										<div class="modal fade" id="editBannerModal{{ $banner->id }}" tabindex="-1" aria-hidden="true">
											<div class="modal-dialog modal-dialog-centered">
												<div class="modal-content">
													<form action="{{ route('banner.update', $banner->id) }}" method="POST" enctype="multipart/form-data">
														@csrf
														@method('PUT')
														<div class="modal-header">
															<h5 class="modal-title">Edit Banner</h5>
															<button type="button" class="btn-close" data-bs-dismiss="modal"></button>
														</div>
														<div class="modal-body">

															<div class="mb-3 text-center">
																<img src="{{ asset('storage/' . $banner->image) }}"
																	style="width: 100%; max-height: 160px; object-fit: cover; border-radius: 6px;">
															</div>

															<div class="mb-3">
																<label class="form-label">Replace Image (optional)</label>
																<input type="file" name="image" class="form-control" accept="image/png,image/jpeg,image/webp">
																<small class="text-muted">Leave empty to keep the current image.</small>
															</div>

															<div class="mb-3">
																<label class="form-label">Title</label>
																<input type="text" name="title" class="form-control" value="{{ $banner->title }}" placeholder="e.g. Diwali Sale Banner">
															</div>

															<div class="mb-3">
																<label class="form-label">Redirect Link</label>
																<input type="url" name="redirect_link" class="form-control" value="{{ $banner->redirect_link }}" placeholder="https://example.com/offer">
															</div>

															<div class="mb-0">
																<label class="form-label">Position</label>
																<input type="number" name="position" class="form-control" value="{{ $banner->position }}" min="0">
															</div>

														</div>
														<div class="modal-footer">
															<button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
															<button type="submit" class="btn btn-primary">Save Changes</button>
														</div>
													</form>
												</div>
											</div>
										</div>
										<!-- End Edit Modal -->

									@empty
										<tr>
											<td colspan="7" class="text-center text-muted py-4">No banners uploaded yet.</td>
										</tr>
									@endforelse
								</tbody>
							</table>
						</div>
					</div>
				</div>
			</div>
		</div>

	</div>

	<!-- Add Banner Modal -->
	<div class="modal fade" id="addBannerModal" tabindex="-1" aria-hidden="true">
		<div class="modal-dialog modal-dialog-centered">
			<div class="modal-content">
				<form action="{{ route('banner.store') }}" method="POST" enctype="multipart/form-data">
					@csrf
					<div class="modal-header">
						<h5 class="modal-title">Add New Banner</h5>
						<button type="button" class="btn-close" data-bs-dismiss="modal"></button>
					</div>
					<div class="modal-body">

						<div class="mb-3">
							<label class="form-label">Banner Image <span class="text-danger">*</span></label>
							<input type="file" name="image" class="form-control" accept="image/png,image/jpeg,image/webp" required>
							<small class="text-muted">Recommended size: 1600x600px. JPG, PNG or WEBP, max 2MB.</small>
						</div>

						<div class="mb-3">
							<label class="form-label">Title <span class="text-muted">(internal, optional)</span></label>
							<input type="text" name="title" class="form-control" placeholder="e.g. Diwali Sale Banner">
						</div>

						<div class="mb-3">
							<label class="form-label">Redirect Link <span class="text-muted">(optional)</span></label>
							<input type="url" name="redirect_link" class="form-control" placeholder="https://example.com/offer">
						</div>

						<div class="mb-0">
							<label class="form-label">Position <span class="text-muted">(lower shows first)</span></label>
							<input type="number" name="position" class="form-control" value="0" min="0">
						</div>

					</div>
					<div class="modal-footer">
						<button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancel</button>
						<button type="submit" class="btn btn-primary">Upload Banner</button>
					</div>
				</form>
			</div>
		</div>
	</div>
	<!-- End Add Banner Modal -->

@endsection