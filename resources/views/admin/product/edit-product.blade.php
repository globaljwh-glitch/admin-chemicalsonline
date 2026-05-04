@extends('layouts.admin-app')

@section('content')

    <style>
        .multiline-box {
            background: #fdfdfd;
            border: 1px solid #ced4da;
            padding: 10px;
            border-radius: 0.25rem;
            font-family: 'Courier New', Courier, monospace;
            min-height: 120px;
            resize: vertical;
        }

        .multiline-box:focus {
            border-color: #000000ff;
            box-shadow: 0 0 5px rgba(7, 7, 7, 0.25);
        }
    .existing-file {
                display: flex;
                align-items: center;
                gap: .5rem;
                margin-bottom: .5rem;
            }

            .existing-file img {
                max-width: 90px;
                max-height: 70px;
                object-fit: cover;
                border: 1px solid #ddd;
                padding: 2px;
                border-radius: 4px;
            }
        </style>

        <div id="content" class="main-content">
            <div class="container mt-4">

                {{-- Alerts --}}
                @if($errors->any())
                    <div class="alert alert-danger">Please check the form for issues.</div>
                @endif

                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show">
                        {{ session('error') }}
                        <button class="close" data-dismiss="alert">&times;</button>
                    </div>
                @endif

                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show">
                        {!! session('success') !!}
                        <button class="close" data-dismiss="alert">&times;</button>
                    </div>
                @endif

                {{-- Main Card --}}
                <div class="card mb-4">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h3 class="mb-0">Edit Product - #{{ $product->id }}</h3>

                        <button class="btn btn-success px-4 py-2 font-weight-bold" form="productForm">
                            <i class="fas fa-save mr-1"></i> Update
                        </button>
                    </div>

                    <form id="productForm" method="POST" action="{{ route('admin.update-product', encrypt($product->id)) }}" enctype="multipart/form-data">
                        @csrf
                       

                        {{-- CARD 1 - BASIC INFORMATION --}}
                        <div class="card-body border rounded mb-4 p-4 shadow-sm">
                            <h5 class="mb-3 font-weight-bold text-primary" style="color:#3b3f5c !important;">
                                Basic Information
                            </h5>

                            <div class="form-row">

                                {{-- Product No --}}
                                <div class="form-group col-md-6 pr-4">
                                    <label>Product No</label>
                                    <input type="text" name="product_no" class="form-control"
                                           placeholder="Enter Product Number" value="{{ old('product_no', $product->product_no) }}">
                                    @error('product_no')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                {{-- Product Name --}}
                                <div class="form-group col-md-6">
                                    <label>Product Name</label>
                                    <input type="text" name="product_name" class="form-control"
                                           placeholder="Enter Product Name" value="{{ old('product_name', $product->name) }}">
                                    @error('product_name')
                                        <small class="text-danger">{{ $message }}</small>
                                    @enderror
                                </div>

                                {{-- Supplier --}}
                                <div class="form-group col-md-6 pr-4">
                                    <label>Supplier</label>
                                    <input type="text" name="supplier" class="form-control"
                                           placeholder="Enter Supplier Name" value="{{ old('supplier', $product->supplier) }}">
                                    @error('supplier') <small class="text-danger">{{ $message }}</small> @enderror
                                </div>

                                {{-- CAS --}}
                                <div class="form-group col-md-6">
                                    <label>CAS</label>
                                    <input type="text" name="cas" class="form-control"
                                           placeholder="Enter CAS Number" value="{{ old('cas', $product->cas_no) }}">
                                    @error('cas') <small class="text-danger">{{ $message }}</small> @enderror
                                </div>

                                {{-- Synonyms --}}
                                @php
                                    $synonyms = old('synonyms', (array) json_decode($product->synonyms ?? '[]'));
                                    if (!is_array($synonyms))
                                        $synonyms = (array) $synonyms;
                                    if (count($synonyms) === 0)
                                        $synonyms = [''];
                                @endphp
                                <div class="form-group col-md-6 pr-4">
                                    <label>Synonyms</label>
                                    <div id="synonyms-wrapper">
                                        @foreach($synonyms as $idx => $s)
                                            <div class="input-group mb-2">
                                                <input type="text" name="synonyms[]" class="form-control" placeholder="Enter Synonym" value="{{ $s }}">
                                                <div class="input-group-append">
                                                    <button class="btn btn-danger remove-field {{ $idx == 0 && count($synonyms) == 1 ? 'd-none' : '' }}" type="button">&times;</button>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                    <button type="button" class="btn btn-sm btn-primary add-field"
                                            data-wrapper="#synonyms-wrapper" data-placeholder="Enter Synonym">
                                        + Add Synonym
                                    </button>
                                    @error('synonyms.*') <small class="text-danger">{{ $message }}</small> @enderror
                                </div>

                                {{-- Applications --}}
                                @php
                                    $applications = old('applications', (array) json_decode($product->applications ?? '[]'));
                                    if (!is_array($applications))
                                        $applications = (array) $applications;
                                    if (count($applications) === 0)
                                        $applications = [''];
                                @endphp
                                <div class="form-group col-md-6">
                                    <label>Applications</label>
                                    <div id="applications-wrapper">
                                        @foreach($applications as $idx => $a)
                                            <div class="input-group mb-2">
                                                <input type="text" name="applications[]" class="form-control" placeholder="Enter Application" value="{{ $a }}">
                                                <div class="input-group-append">
                                                    <button class="btn btn-danger remove-field {{ $idx == 0 && count($applications) == 1 ? 'd-none' : '' }}" type="button">&times;</button>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                    <button type="button" class="btn btn-sm btn-primary add-field"
                                            data-wrapper="#applications-wrapper" data-placeholder="Enter Application">
                                        + Add Application
                                    </button>
                                    @error('applications.*') <small class="text-danger">{{ $message }}</small> @enderror
                                </div>

                                {{-- Characteristics --}}
                                <div class="form-group col-md-6 pr-4">
                                    <label>Characteristics</label>
                                    <textarea name="characteristics" class="form-control multiline-box"
                                              placeholder="Enter Characteristics">{{ old('characteristics', $product->characteristics) }}</textarea>
                                    @error('characteristics') <small class="text-danger">{{ $message }}</small> @enderror
                                </div>

                                {{-- Description --}}
                                <div class="form-group col-md-6">
                                    <label>Description</label>
                                    <textarea name="description" class="form-control multiline-box"
                                              placeholder="Enter Description">{{ old('description', $product->description) }}</textarea>
                                    @error('description') <small class="text-danger">{{ $message }}</small> @enderror
                                </div>

                                {{-- Recommended Use --}}
                                @php
                                    $recommended = old('recommended', (array) json_decode($product->recommended_use ?? '[]'));
                                    if (!is_array($recommended))
                                        $recommended = (array) $recommended;
                                    if (count($recommended) === 0)
                                        $recommended = [''];
                                @endphp
                                <div class="form-group col-md-6 pr-4">
                                    <label>Recommended Use</label>
                                    <div id="recommended-wrapper">
                                        @foreach($recommended as $idx => $r)
                                            <div class="input-group mb-2">
                                                <input type="text" name="recommended[]" class="form-control" placeholder="Enter Recommended Use" value="{{ $r }}">
                                                <div class="input-group-append">
                                                    <button class="btn btn-danger remove-field {{ $idx == 0 && count($recommended) == 1 ? 'd-none' : '' }}" type="button">&times;</button>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                    <button type="button" class="btn btn-sm btn-primary add-field"
                                            data-wrapper="#recommended-wrapper" data-placeholder="Enter Recommended Use">
                                        + Add Recommended Use
                                    </button>
                                    @error('recommended.*') <small class="text-danger">{{ $message }}</small> @enderror
                                </div>

                                {{-- Product Image(s) --}}
                                <div class="form-group col-md-6">
                                    <label>Product Image</label>

                                    @if($productImages->count())
                                            <div class="mb-2">
                                                @foreach($productImages as $img)
                                                    <div class="existing-file">

                                                        @if($img->image && file_exists(storage_path('app/public/' . $img->image)))
                                                            <img src="{{ asset('storage/' . $img->image) }}" alt="product image">
                                                        @endif

                                                        <div>
                                                            <div>{{ basename($img->image) }}</div>
                                                            <div class="form-check">
                                                                <input type="checkbox" name="remove_images[]" value="{{ $img->id }}" id="remove_image_{{ $img->id }}">
                                                                <label for="remove_image_{{ $img->id }}">Delete</label>
                                                            </div>
                                                        </div>

                                                    </div>
                                                @endforeach
                                            </div>
                                        @endif


                                    <input type="file" name="product_image" class="form-control">
                                    <small class="form-text text-muted">Upload a new image to add (old images remain unless you tick "Delete").</small>
                                    @error('product_image') <small class="text-danger">{{ $message }}</small> @enderror
                                </div>

                                {{-- Price --}}
                                <div class="form-group col-md-6 pr-4">
                                    <label>Price</label>
                                    <input type="text" name="price" class="form-control"
                                           placeholder="Enter Price" value="{{ old('price', $product->price) }}">
                                    @error('price') <small class="text-danger">{{ $message }}</small> @enderror
                                </div>

                                <input type="hidden" name="categories[]" id="final_categories">

                                {{-- Main Category (MULTI SELECT) --}}
                                <div class="form-group col-md-6">
                                    <label>Main Category</label>
                                    <select id="main_category" class="form-control selectpicker" multiple>
                                        @foreach($categories as $cat)
                                            <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                                        @endforeach
                                    </select>
                                </div>

                                {{-- Sub Category --}}
                                <div class="form-group col-md-6" id="subCatBox" style="display:none;">
                                    <label>Category</label>
                                    <select id="sub_category" class="form-control selectpicker" multiple>
                                    </select>
                                </div>

                                {{-- Sub-Sub Category --}}
                                <div class="form-group col-md-6" id="subSubCatBox" style="display:none;">
                                    <label>Sub-Category</label>
                                    <select id="sub_sub_category" class="form-control selectpicker" multiple>
                                    </select>
                                </div>
                            <script>
                                var selectedHierarchy = @json($selectedHierarchy);  
                                var savedLowestCategory = @json($savedLowestCategory); 
                            </script>
                                {{-- Quantity --}}
                                <div class="form-group col-md-6">
                                    <label>Quantity</label>
                                    <input type="text" name="quantity" class="form-control"
                                           placeholder="Enter quantity" value="{{ old('quantity', $product->quantity) }}">
                                    @error('quantity') <small class="text-danger">{{ $message }}</small> @enderror
                                </div>

                                <div class="form-group col-md-6 pr-4">
                                    <label>Package Type</label>
                                    <input type="text" name="package_type" class="form-control"
                                           placeholder="Enter Package type" value="{{ old('package_type', $product->package_type) }}">
                                    @error('package_type') <small class="text-danger">{{ $message }}</small> @enderror
                                </div>
                            </div>
                        </div>

                        {{-- CARD 2 - DOCUMENTS --}}
                        <div class="card-body border rounded mb-4 p-4 shadow-sm">
                            <h5 class="mb-3 font-weight-bold text-primary" style="color:#3b3f5c !important;">Upload Documents</h5>

                            <div class="form-row">

                                {{-- Technical Docs --}}
                                <div class="form-group col-md-6 pr-4">
                                    <label>Technical Documents</label>

                                    {{-- existing technical docs --}}
                                    @if($technicalDocs->count())
                                        <div class="mb-2">
                                            @foreach($technicalDocs as $doc)
                                                <div class="existing-file">
                                                    <div>
                                                        <a target="_blank" href="{{ asset($doc->file) }}">{{ $doc->name ?: basename($doc->file) }}</a>
                                                        <div class="form-check">
                                                            <input type="checkbox" name="remove_docs[]" value="{{ $doc->id }}" id="remove_doc_{{ $doc->id }}">
                                                            <label for="remove_doc_{{ $doc->id }}">Delete</label>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    @endif

                                    <div id="technical-doc-wrapper">
                                        @php
                                            $old_tech_names = old('technical_doc_name', []);
                                        @endphp
                                        @if(count($old_tech_names))
                                            @foreach($old_tech_names as $k => $n)
                                                <div class="input-group mb-3">
                                                    <input type="text" name="technical_doc_name[]" class="form-control" placeholder="Enter Document Name" value="{{ $n }}">
                                                    <input type="file" name="technical_doc_file[]" class="form-control">
                                                    <div class="input-group-append">
                                                        <button class="btn btn-danger remove-field-doc {{ $k == 0 ? 'd-none' : '' }}" type="button">&times;</button>
                                                    </div>
                                                </div>
                                            @endforeach
                                        @else
                                            <div class="input-group mb-3">
                                                <input type="text" name="technical_doc_name[]" class="form-control" placeholder="Enter Document Name">
                                                <input type="file" name="technical_doc_file[]" class="form-control">
                                                <div class="input-group-append">
                                                    <button class="btn btn-danger remove-field-doc d-none" type="button">&times;</button>
                                                </div>
                                            </div>
                                        @endif
                                    </div>

                                    <button type="button" class="btn btn-sm btn-primary add-field-doc" data-wrapper="#technical-doc-wrapper">
                                        + Add Technical Document
                                    </button>

                                    @error('technical_doc_name.*') <small class="text-danger">{{ $message }}</small> @enderror
                                    @error('technical_doc_file.*') <small class="text-danger">{{ $message }}</small> @enderror
                                </div>

                                {{-- Product Docs --}}
                                <div class="form-group col-md-6">
                                    <label>Product Documents</label>

                                    {{-- existing product docs --}}
                                    @if($productDocs->count())
                                        <div class="mb-2">
                                            @foreach($productDocs as $doc)
                                                <div class="existing-file">
                                                    <div>
                                                        <a target="_blank" href="{{ asset($doc->file) }}">{{ $doc->name ?: basename($doc->file) }}</a>
                                                        <div class="form-check">
                                                            <input type="checkbox" name="remove_docs[]" value="{{ $doc->id }}" id="remove_doc_{{ $doc->id }}">
                                                            <label for="remove_doc_{{ $doc->id }}">Delete</label>
                                                        </div>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    @endif

                                    <div id="product-doc-wrapper">
                                        @php
                                            $old_prod_names = old('product_doc_name', []);
                                        @endphp
                                        @if(count($old_prod_names))
                                            @foreach($old_prod_names as $k => $n)
                                                <div class="input-group mb-3">
                                                    <input type="text" name="product_doc_name[]" class="form-control" placeholder="Enter Document Name" value="{{ $n }}">
                                                    <input type="file" name="product_doc_file[]" class="form-control">
                                                    <div class="input-group-append">
                                                        <button class="btn btn-danger remove-field-doc {{ $k == 0 ? 'd-none' : '' }}" type="button">&times;</button>
                                                    </div>
                                                </div>
                                            @endforeach
                                        @else
                                            <div class="input-group mb-3">
                                                <input type="text" name="product_doc_name[]" class="form-control" placeholder="Enter Document Name">
                                                <input type="file" name="product_doc_file[]" class="form-control">
                                                <div class="input-group-append">
                                                    <button class="btn btn-danger remove-field-doc d-none" type="button">&times;</button>
                                                </div>
                                            </div>
                                        @endif
                                    </div>

                                    <button type="button" class="btn btn-sm btn-primary add-field-doc" data-wrapper="#product-doc-wrapper">
                                        + Add Product Document
                                    </button>

                                    @error('product_doc_name.*') <small class="text-danger">{{ $message }}</small> @enderror
                                    @error('product_doc_file.*') <small class="text-danger">{{ $message }}</small> @enderror
                                </div>
                            </div>
                        </div>

                        {{-- CARD 3 - PRODUCT DETAILS --}}
                        <div class="card-body border rounded mb-4 p-4 shadow-sm">
                            <h5 class="mb-3 font-weight-bold text-primary" style="color:#3b3f5c !important;">Product Details</h5>

                            <div class="form-row">

                                <div class="form-group col-md-6 pr-4">
                                    <label>Retired Product No</label>
                                    <input type="text" name="retired_product_no" class="form-control"
                                           placeholder="Enter Retired Product Number" value="{{ old('retired_product_no', $product->retired_product_no) }}">
                                    @error('retired_product_no') <small class="text-danger">{{ $message }}</small> @enderror
                                </div>

                                <div class="form-group col-md-6">
                                    <label>Grade</label>
                                    <input type="text" name="grade" class="form-control"
                                           placeholder="Enter Grade" value="{{ old('grade', $product->grade) }}">
                                    @error('grade') <small class="text-danger">{{ $message }}</small> @enderror
                                </div>

                                <div class="form-group col-md-6 pr-4">
                                    <label>Form</label>
                                    <input type="text" name="form" class="form-control"
                                           placeholder="Enter Form" value="{{ old('form', $product->form) }}">
                                    @error('form') <small class="text-danger">{{ $message }}</small> @enderror
                                </div>

                                {{-- Prohibited Uses --}}
                                @php
                                    $prohibited = old('prohibited', (array) json_decode($product->prohibited_uses ?? '[]'));
                                    if (!is_array($prohibited))
                                        $prohibited = (array) $prohibited;
                                    if (count($prohibited) === 0)
                                        $prohibited = [''];
                                @endphp
                                <div class="form-group col-md-6">
                                    <label>Prohibited Uses</label>
                                    <div id="prohibited-wrapper">
                                        @foreach($prohibited as $idx => $p)
                                            <div class="input-group mb-2">
                                                <input type="text" name="prohibited[]" class="form-control" placeholder="Enter Prohibited Use" value="{{ $p }}">
                                                <div class="input-group-append">
                                                    <button class="btn btn-danger remove-field {{ $idx == 0 && count($prohibited) == 1 ? 'd-none' : '' }}" type="button">&times;</button>
                                                </div>
                                            </div>
                                        @endforeach
                                    </div>
                                    <button type="button" class="btn btn-sm btn-primary add-field"
                                            data-wrapper="#prohibited-wrapper" data-placeholder="Enter Prohibited Use">
                                        + Add Prohibited Use
                                    </button>
                                    @error('prohibited.*') <small class="text-danger">{{ $message }}</small> @enderror
                                </div>

                                {{-- Auto Fields --}}
                                @php
                                    $fields = [
                                        'appearance' => 'Appearance',
                                        'auto_ignition_temperature' => 'Auto Ignition Temperature',
                                        'boiling_point' => 'Boiling Point',
                                        'color' => 'Color',
                                        'density' => 'Density',
                                        'flash_point' => 'Flash Point',
                                        'kinematic_viscosity' => 'Kinematic Viscosity',
                                        'lower_explosion_limit' => 'Lower Explosion Limit',
                                        'melting_point' => 'Melting Point',
                                        'odor' => 'Odor',
                                        'partition_coefficient' => 'Partition Coefficient',
                                        'ph_value' => 'pH',
                                        'relative_density' => 'Relative Density',
                                        'relative_vapor_density' => 'Relative Vapor Density',
                                        'upper_explosion_limit' => 'Upper Explosion Limit',
                                        'vapor_pressure' => 'Vapor Pressure',
                                        'solubility_water' => 'Solubility in Water',
                                        'dynamic_viscosity' => 'Dynamic Viscosity',
                                        'evaporation_rate' => 'Evaporation Rate',
                                        'freezing_point' => 'Freezing Point',
                                        'odor_threshold' => 'Odor Threshold',
                                        'inci' => 'INCI',
                                        'benefits' => 'Benefits',
                                        'california_prop' => 'California Prop 65',
                                        'certifications' => 'Certifications',
                                        'thermal_decomposition' => 'Thermal Decomposition',
                                        'gmo' => 'GMO',
                                        'application_type' => 'Application Type',
                                        'sustainability_characteristics' => 'Sustainability Characteristics',
                                        'bulk_density' => 'Bulk Density',
                                        'solubility_solvents' => 'Solubility in Other Solvents',
                                        'surface_tension' => 'Surface Tension',
                                        'oxidizing_properties' => 'Oxidizing Properties',
                                        'hazardous_air_pollutant' => 'Hazardous Air Pollutants',
                                        'non_voc' => 'Non VOC',
                                        'voc' => 'VOC',
                                        'voc_vapor_pressure' => 'VOC Vapour Pressure',
                                        'renewable_carbon' => 'Renewable Carbon',

                                    ];
                                @endphp

                                @foreach($fields as $name => $label)
                                    <div class="form-group col-md-6 {{ $loop->iteration % 2 == 1 ? 'pr-4' : '' }}">
                                        <label>{{ $label }}</label>
                                        <input type="text" name="{{ $name }}" class="form-control"
                                               placeholder="Enter {{ $label }}" value="{{ old($name, $product->$name) }}">
                                        @error($name) <small class="text-danger">{{ $message }}</small> @enderror
                                    </div>
                                @endforeach

                            </div>
                        </div>

                    </form>
                </div>

            </div>
        </div>

        {{-- JS --}}
        <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

        <script>
            $(document).ready(function () {

                /** Add document fields **/
                $('.add-field-doc').on('click', function () {
                    let wrapper = $($(this).data('wrapper'));
                    let namePrefix = wrapper.attr('id').includes('technical') ? 'technical_doc' : 'product_doc';

                    let html = `
                    <div class="input-group mb-3">
                        <input type="text" name="${namePrefix}_name[]" class="form-control" placeholder="Enter Document Name">
                        <input type="file" name="${namePrefix}_file[]" class="form-control">
                        <div class="input-group-append">
                            <button class="btn btn-danger remove-field-doc" type="button">&times;</button>
                        </div>
                    </div>
                    `;

                    wrapper.append(html);
                });

                /** Remove document fields **/
                $(document).on('click', '.remove-field-doc', function () {
                    $(this).closest('.input-group').remove();
                });

                /** Add dynamic text fields **/
                $('.add-field').on('click', function () {
                    let wrapper = $($(this).data('wrapper'));
                    let placeholder = $(this).data('placeholder');
                    let name = wrapper.attr('id').replace('-wrapper', '');

                    let html = `
                    <div class="input-group mb-2">
                        <input type="text" name="${name}[]" class="form-control" placeholder="${placeholder}">
                        <div class="input-group-append">
                            <button class="btn btn-danger remove-field" type="button">&times;</button>
                        </div>
                    </div>
                    `;

                    wrapper.append(html);
                    updateRemoveButtons(wrapper);
                });

                /** Remove dynamic text field **/
                $(document).on('click', '.remove-field', function () {
                    let wrapper = $(this).closest('div[id$="-wrapper"]');
                    $(this).closest('.input-group').remove();
                    updateRemoveButtons(wrapper);
                });

                /** Enable remove button only for rows beyond first **/
                function updateRemoveButtons(wrapper) {
                    let rows = wrapper.find('.input-group');
                    rows.find('.remove-field').addClass('d-none');
                    rows.slice(1).find('.remove-field').removeClass('d-none');
                    // for doc remove buttons (remove-field-doc): hide in first row
                    wrapper.find('.input-group').each(function(i){
                        if(i==0) $(this).find('.remove-field-doc').addClass('d-none');
                        else $(this).find('.remove-field-doc').removeClass('d-none');
                    });
                }

                $('div[id$="-wrapper"]').each(function () {
                    updateRemoveButtons($(this));
                });
                let subCatUrl = "{{ route('admin.get_subcat', ':id') }}";

                function uniqueById(arr) {
                    const map = {};
                    arr.forEach(v => map[v.id] = v);
                    return Object.values(map);
                }

                $(document).ready(function () {
$('#main_category').on('change', function () {
               
                let selectedMain = $(this).val(); // array
                $('#sub_category').empty();
                $('#subSubCatBox').hide(); 
                $('#sub_category').selectpicker('refresh');

                if (!selectedMain || selectedMain.length === 0) {
                    $('#subCatBox').hide();
                    return;
                }

                let allSubs = [];

                let ajaxCalls = selectedMain.map(function (catID) {
                    let url = subCatUrl.replace(':id', catID);

                    return $.get(url, function (data) {
                        allSubs = allSubs.concat(data);
                    });
                });

                $.when.apply($, ajaxCalls).then(function () {
                    allSubs = uniqueById(allSubs);

                    if (allSubs.length > 0) {
                        let html = '';
                        $.each(allSubs, function (i, item) {
                            html += `<option value="${item.id}">${item.name}</option>`;
                        });

                        $('#sub_category').html(html);
                        $('#subCatBox').show();
                        $('#sub_category').selectpicker('refresh');
                    } else {
                        $('#subCatBox').hide();
                    }
                });
                 updateFinalCategories();
            });


            // ------------------------------
            // When SUB CATEGORY changes
            // ------------------------------
            $('#sub_category').on('change', function () {

                let selectedSubs = $(this).val();
                $('#sub_sub_category').empty();
                $('#sub_sub_category').selectpicker('refresh');

                if (!selectedSubs || selectedSubs.length === 0) {
                    $('#subSubCatBox').hide();
                    return;
                }

                let allSubSubs = [];

                let ajaxCalls = selectedSubs.map(function (subCatID) {
                    let url = subCatUrl.replace(':id', subCatID);

                    return $.get(url, function (data) {
                        allSubSubs = allSubSubs.concat(data);
                    });
                });

                $.when.apply($, ajaxCalls).then(function () {

                    allSubSubs = uniqueById(allSubSubs);

                    if (allSubSubs.length > 0) {
                        let html = '';
                        $.each(allSubSubs, function (i, item) {
                            html += `<option value="${item.id}">${item.name}</option>`;
                        });

                        $('#sub_sub_category').html(html);
                        $('#subSubCatBox').show();
                        $('#sub_sub_category').selectpicker('refresh');
                    } else {
                        $('#subSubCatBox').hide();
                    }
                });
                updateFinalCategories();
            });
            $('#sub_sub_category').on('change', function () {
    updateFinalCategories();
});

                    // -------------------------
                    // STEP 1: Preselect Main Category
                    // -------------------------
                    if (selectedHierarchy.length > 0) {

                        // find all main categories in hierarchy
                        let mainSelected = selectedHierarchy.filter(id => {
                            let el = $('#main_category option[value="'+id+'"]');
                            return el.length > 0;
                        });

                        $('#main_category').selectpicker('val', mainSelected).trigger('change');

                        // STEP 2: Load sub categories then continue
                        loadSubCategories(mainSelected).then(() => {

                            let subSelected = selectedHierarchy.filter(id => {
                                let el = $('#sub_category option[value="'+id+'"]');
                                return el.length > 0;
                            });

                            $('#sub_category').selectpicker('val', subSelected).trigger('change');

                            // STEP 3: Load sub-sub categories then continue
                            loadSubSubCategories(subSelected).then(() => {

                                let subSubSelected = selectedHierarchy.filter(id => {
                                    let el = $('#sub_sub_category option[value="'+id+'"]');
                                    return el.length > 0;
                                });

                                $('#sub_sub_category').selectpicker('val', subSubSelected);

                                // Final lowest level saved category
                                $('#final_categories').val(JSON.stringify(savedLowestCategory));
                            });
                        });
                    }
                });
                    function loadSubCategories(mainSelected) {

                        return new Promise((resolve) => {
                            if (!mainSelected || mainSelected.length === 0) {
                                $('#subCategoryBox').hide();
                                return resolve();
                            }

                            let allSubs = [];
                            let ajaxCalls = mainSelected.map(function (catID) {
                                let url = subCatUrl.replace(':id', catID);

                                return $.get(url, function (data) {
                                    allSubs = allSubs.concat(data);
                                });
                            });

                            $.when.apply($, ajaxCalls).then(function () {
                                allSubs = uniqueById(allSubs);

                                if (allSubs.length > 0) {
                                    let html = '';
                                    $.each(allSubs, function (i, item) {
                                        html += `<option value="${item.id}">${item.name}</option>`;
                                    });

                                    $('#sub_category').html(html);
                                    $('#subCatBox').show();
                                    $('#sub_category').selectpicker('refresh');
                                }
                                resolve();
                            });
                        });
                    }

                    function loadSubSubCategories(subSelected) {

                        return new Promise((resolve) => {
                            if (!subSelected || subSelected.length === 0) {
                                $('#subSubCatBox').hide();
                                return resolve();
                            }

                            let all = [];
                            let ajaxCalls = subSelected.map(function (subID) {
                                let url = subCatUrl.replace(':id', subID);

                                return $.get(url, function (data) {
                                    all = all.concat(data);
                                });
                            });

                            $.when.apply($, ajaxCalls).then(function () {
                                all = uniqueById(all);

                                if (all.length > 0) {
                                    let html = '';
                                    $.each(all, function (i, item) {
                                        html += `<option value="${item.id}">${item.name}</option>`;
                                    });

                                    $('#sub_sub_category').html(html);
                                    $('#subSubCatBox').show();
                                    $('#sub_sub_category').selectpicker('refresh');
                                }
                                resolve();
                            });
                        });
                    }

                    function updateFinalCategories() {
                    let main = $('#main_category').val() || [];
                    let sub = $('#sub_category').val() || [];
                    let subsub = $('#sub_sub_category').val() || [];

                    let final = [];

                    if (subsub.length > 0) {
                        final = subsub;
                    } else if (sub.length > 0) {
                        final = sub;
                    } else {
                        final = main;
                    }

                    $('#final_categories').val(JSON.stringify(final));
                }


            });
        </script>

@endsection
