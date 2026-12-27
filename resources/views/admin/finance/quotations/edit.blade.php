@extends('admin.layouts.app')

@section('title', 'Edit Quotation')

@section('content')
    @include('admin.finance.quotations._form', ['quotation' => $quotation])
@endsection
