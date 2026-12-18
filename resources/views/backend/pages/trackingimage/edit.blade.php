
<form id="EditForm"
    method="POST"
    enctype="multipart/form-data"
    action="{{ route('trackingimage.update', $trackingimage->id) }}">

    @csrf
    @method('PUT')

    <div class="modal-header">

        <h1 class="modal-title fs-5" id="exampleModalLabel">
            Edit Tracking Image
        </h1>

        <button type="button" class="btn-close"
            data-bs-dismiss="modal">
        </button>

    </div>

    <div class="modal-body">

        <div class="row">

            <div class="server_side_error"></div>

            <!-- Title -->
            <div class="col-md-12">
                <div class="form-group">

                    <label>Title</label>

                    <input type="text"
                        class="form-control"
                        name="title"
                        value="{{ $trackingimage->title }}"
                        placeholder="Enter Title">

                </div>
            </div>

            <!-- Description -->
            <div class="col-md-12">
                <div class="form-group">

                    <label>Description</label>

                    <textarea
                        class="form-control tinymceText"
                        name="description"
                        rows="4"
                        placeholder="Enter Description">{!! $trackingimage->description !!}</textarea>

                </div>
            </div>

            <!-- Image -->
            <div class="col-md-6">
                <div class="form-group">

                    <label>Image</label>

                    <input type="file"
                        class="form-control"
                        name="image"
                        accept="image/jpeg,image/png,image/webp">

                    @if ($trackingimage->image)

                        <img src="{{ asset($trackingimage->image) }}"
                            width="120"
                            class="mt-2"
                            alt="Tracking Image">

                    @endif

                </div>
            </div>

            <!-- Serial -->
            <div class="col-md-6">
                <div class="form-group">

                    <label>Serial</label>

                    <input type="text"
                        class="form-control"
                        name="serial"
                        value="{{ $trackingimage->serial }}"
                        placeholder="Enter Serial">

                </div>
            </div>

            <!-- Status -->
            <div class="col-md-6">
                <div class="form-group">

                    <label>Status</label>

                    <select name="status" class="form-control">

                        <option value="1"
                            {{ $trackingimage->status == 1 ? 'selected' : '' }}>
                            Active
                        </option>

                        <option value="2"
                            {{ $trackingimage->status == 2 ? 'selected' : '' }}>
                            Inactive
                        </option>

                    </select>

                </div>
            </div>

        </div>

    </div>

    <div class="modal-footer">

        <button type="submit"
            id="EditFormSubmitBtn"
            class="btn btn-sm btn-primary">

            Update

        </button>

    </div>

</form>
