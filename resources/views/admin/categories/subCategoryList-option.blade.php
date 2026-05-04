<?php $dash .='&nbsp;&nbsp;&nbsp;&nbsp;'; ?>
@foreach($subcategories as $subcategory)
    <option value="{{$subcategory->id}}" class="{{(!empty($subcategory->subcategory)>0)?'category-second':''}}" {{(isset($pdetail->category_id) && $pdetail->category_id==$subcategory->id)?'selected':''}}>{!! $dash !!}{{$subcategory->name}}--{{$subcategory->id}}</option>
    @if(!empty($subcategory->subcategory))
        @include('admin.subCategoryList-option',['subcategories' => $subcategory->subcategory])
    @endif
@endforeach