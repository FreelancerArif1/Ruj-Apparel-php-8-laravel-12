<form id="EditForm"
    method="POST"
    enctype="multipart/form-data"
    action="{{ route('samplecategory.update', $samplecategory->id) }}">

    @csrf

    @method('PUT')

    <div class="modal-header">

        <h1 class="modal-title fs-5" id="exampleModalLabel">
            Edit Sample Category
        </h1>

        <button type="button"
            class="btn-close"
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
                        value="{{ $samplecategory->title }}"
                        placeholder="Enter Title">

                </div>

            </div>


            <!-- <div class="col-md-12">

                <div class="form-group">

                    <label>Short Description</label>

                    <textarea
                        class="form-control tinymceText"
                        name="short_description"
                        rows="3"
                        placeholder="Enter Short Description">{!! $samplecategory->short_description !!}</textarea>

                </div>

            </div>
            <div class="col-md-6">

                <div class="form-group">

                    <label>Image</label>

                    <input type="file"
                        class="form-control"
                        name="image">

                    @if ($samplecategory->image)

                        <img src="{{ asset($samplecategory->image) }}"
                            width="120"
                            class="mt-2"
                            alt="">

                    @endif

                </div>

            </div> -->

            <!-- Serial -->

            <div class="col-md-6">

                <div class="form-group">

                    <label>Serial</label>

                    <input type="text"
                        class="form-control"
                        name="serial"
                        value="{{ $samplecategory->serial }}"
                        placeholder="Enter Serial">

                </div>

            </div>

            <!-- Status -->

            <div class="col-md-6">

                <div class="form-group">

                    <label>Status</label>

                    <select name="status" class="form-control">

                        <option value="1"
                            {{ $samplecategory->status == 1 ? 'selected' : '' }}>
                            Active
                        </option>

                        <option value="2"
                            {{ $samplecategory->status == 2 ? 'selected' : '' }}>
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