
<form id="EditForm"
    method="POST"
    enctype="multipart/form-data"
    action="{{ route('ordertracking.update', $ordertracking->id) }}">

    @csrf
    @method('PUT')

    <div class="modal-header">

        <h1 class="modal-title fs-5" id="exampleModalLabel">
            Edit Order Tracking
        </h1>

        <button type="button" class="btn-close"
            data-bs-dismiss="modal">
        </button>

    </div>

    <div class="modal-body">

        <div class="row">

            <div class="server_side_error"></div>

            <!-- Order Code -->
            <div class="col-md-6">
                <div class="form-group">

                    <label>Order Code</label>

                    <input type="text"
                        name="code"
                        class="form-control"
                        value="{{ $ordertracking->code }}"
                        placeholder="Enter Order Code"
                        required>

                </div>
            </div>

            <!-- Product -->
            <div class="col-md-6">
                <div class="form-group">

                    <label>Product</label>

                    <input type="text"
                        name="product"
                        class="form-control"
                        value="{{ $ordertracking->product }}"
                        placeholder="Enter Product">

                </div>
            </div>

            <!-- Fabric -->
            <div class="col-md-6">
                <div class="form-group">

                    <label>Fabric</label>

                    <input type="text"
                        name="fabric"
                        class="form-control"
                        value="{{ $ordertracking->fabric }}"
                        placeholder="Enter Fabric">

                </div>
            </div>

            <!-- Color -->
            <div class="col-md-6">
                <div class="form-group">

                    <label>Color</label>

                    <input type="text"
                        name="color"
                        class="form-control"
                        value="{{ $ordertracking->color }}"
                        placeholder="Enter Color">

                </div>
            </div>

            <!-- Size -->
            <div class="col-md-6">
                <div class="form-group">

                    <label>Size</label>

                    <input type="text"
                        name="size"
                        class="form-control"
                        value="{{ $ordertracking->size }}"
                        placeholder="S, M, L, XL, XXL">

                </div>
            </div>

            <!-- Delivery Date -->
            <div class="col-md-6">
                <div class="form-group">

                    <label>Delivery Date</label>

                    <input type="date"
                        name="delivery_date"
                        class="form-control"
                        value="{{ $ordertracking->delivery_date?->format('Y-m-d') }}">

                </div>
            </div>

            <!-- Thumbnail -->
            <div class="col-md-12">
                <div class="form-group">

                    <label>Product Image</label>

                    <input type="file"
                        name="thumbnail"
                        class="form-control"
                        accept="image/jpeg,image/png,image/webp">

                    @if ($ordertracking->thumbnail)

                        <img
                            src="{{ asset($ordertracking->thumbnail) }}"
                            width="120"
                            class="mt-2"
                            alt="Order Image">

                    @endif

                </div>
            </div>

            <hr class="my-3">

            <!-- Order Stage -->
            <div class="col-md-6">
                <div class="form-group">

                    <label>Order Production Stage</label>

                    <select name="stage_index"
                        id="stage_index"
                        class="form-control"
                        required>

                        @foreach ($stages as $index => $stage)

                            <option value="{{ $index }}"
                                {{ $ordertracking->stage_index == $index ? 'selected' : '' }}>

                                {{ $stage }}

                            </option>

                        @endforeach

                    </select>

                </div>
            </div>

            <!-- Current Status -->
            <div class="col-md-6">
                <div class="form-group">

                    <label>Current Status</label>

                    <input type="text"
                        id="current_status"
                        class="form-control"
                        value="{{ $ordertracking->status }}"
                        readonly>

                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group">
                    <label>Serial</label>
                    <input type="text" class="form-control" name="serial" value="{{ $ordertracking->serial }}"
                        placeholder="Enter serial">
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group">
                    <label>active</label>
                    <select name="active" class="form-control">
                        <option value="1" {{ $ordertracking->active == 1 ? 'selected' : '' }}>Active</option>
                        <option value="2" {{ $ordertracking->active == 2 ? 'selected' : '' }}>Inactive</option>
                    </select>
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group">
                    <label>Show on Homepage</label>
                    <select name="homepage" class="form-control">
                        <option value="1" {{ $ordertracking->homepage == 1 ? 'selected' : '' }}>Yes</option>
                        <option value="0" {{ $ordertracking->homepage == 0 ? 'selected' : '' }}>No</option>
                    </select>
                </div>
            </div>



            <!-- Progress -->
            <div class="col-md-12 mt-3">

                <label>
                    Progress:
                    <strong id="progress_value">
                        {{ $ordertracking->progress_percent }}%
                    </strong>
                </label>

                <div class="progress" style="height: 15px;">

                    <div id="progress_bar"
                        class="progress-bar bg-success"
                        role="progressbar"
                        style="width: {{ $ordertracking->progress_percent }}%;">

                    </div>

                </div>

            </div>

        </div>

    </div>

    <div class="modal-footer">

        <button type="submit"
            id="EditFormSubmitBtn"
            class="btn btn-sm btn-primary">

            Update Order

        </button>

    </div>

</form>


<!-- Dynamic Stage Preview -->

<script>
    $(document).ready(function() {

        const stageData = {
            0: {
                status: 'Confirmed',
                percent: 0
            },
            1: {
                status: 'Cutting',
                percent: 15
            },
            2: {
                status: 'Stitching',
                percent: 30
            },
            3: {
                status: 'Finishing',
                percent: 45
            },
            4: {
                status: 'QC Check',
                percent: 65
            },
            5: {
                status: 'Packing',
                percent: 85
            },
            6: {
                status: 'Shipped',
                percent: 100
            }
        };

        $('#stage_index').on('change', function() {

            let stage = $(this).val();

            let current = stageData[stage];

            $('#current_status').val(current.status);

            $('#progress_value').text(
                current.percent + '%'
            );

            $('#progress_bar').css(
                'width',
                current.percent + '%'
            );

            $('#progress_bar').attr(
                'aria-valuenow',
                current.percent
            );

        });

    });
</script>
