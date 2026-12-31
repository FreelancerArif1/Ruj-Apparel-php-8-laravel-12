
<form id="EditForm"
    method="POST"
    enctype="multipart/form-data"
    action="{{ route('sampledevelopment.update', $sampledevelopment->id) }}">

    @csrf
    @method('PUT')

    <div class="modal-header">

        <h1 class="modal-title fs-5" id="exampleModalLabel">
            Edit Sampledevelopment
        </h1>

        <button type="button" class="btn-close"
            data-bs-dismiss="modal"></button>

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
                        value="{{ $sampledevelopment->title }}"
                        placeholder="Enter Title">

                </div>
            </div>
            <div class="col-md-12">
                <div class="form-group">

                    <label>Sample Category</label>

                    <select name="add_info_2" class="form-control">

                        <option value="">Select Sample Category</option>

                        @foreach ($samplecategories as $samplecategory)
                            <option value="{{ $samplecategory->id }}"
                                {{ $sampledevelopment->add_info_2 == $samplecategory->id ? 'selected' : '' }}>
                                {{ $samplecategory->title }}
                            </option>
                        @endforeach

                    </select>

                </div>
            </div>
            <!-- Short Description -->
            <div class="col-md-12">
                <div class="form-group">

                    <label>Short Description</label>

                    <textarea class="form-control"
                        name="short_description"
                        rows="3"
                        placeholder="Enter Short Description">{{ $sampledevelopment->short_description }}</textarea>

                </div>
            </div>

            <!-- Description -->
            <div class="col-md-12">
                <div class="form-group">

                    <label>Description</label>

                    <textarea class="form-control tinymceText"
                        name="description"
                        rows="5"
                        placeholder="Enter Description">{!! $sampledevelopment->description !!}</textarea>

                </div>
            </div>

            <!-- Banner -->
            <div class="col-md-6">
                <div class="form-group">

                    <label>Banner</label>

                    <input type="file"
                        class="form-control"
                        name="banner"
                        accept="image/*">

                    @if ($sampledevelopment->banner)

                        <img src="{{ asset($sampledevelopment->banner) }}"
                            width="120"
                            class="mt-2"
                            alt="Banner">

                    @endif

                </div>
            </div>

            <!-- Image -->
            <div class="col-md-6">
                <div class="form-group">

                    <label>Image</label>

                    <input type="file"
                        class="form-control"
                        name="image"
                        accept="image/*">

                    @if ($sampledevelopment->image)

                        <img src="{{ asset($sampledevelopment->image) }}"
                            width="120"
                            class="mt-2"
                            alt="Image">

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
                        value="{{ $sampledevelopment->serial }}"
                        placeholder="Enter Serial">

                </div>
            </div>

            <!-- Status -->
            <div class="col-md-6">
                <div class="form-group">

                    <label>Status</label>

                    <select name="status" class="form-control">

                        <option value="1"
                            {{ $sampledevelopment->status == 1 ? 'selected' : '' }}>
                            Active
                        </option>

                        <option value="2"
                            {{ $sampledevelopment->status == 2 ? 'selected' : '' }}>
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
