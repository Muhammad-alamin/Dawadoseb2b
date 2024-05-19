@extends('front.layouts.master')
@section('content')
<!-- breadcrumb start -->
<div class="breadcrumb-section">
    <div class="container">
        <div class="row">
            <div class="col-sm-6">
                <div class="page-title">
                    <h2>@lang('public.cart')</h2>
                </div>
            </div>
            <div class="col-sm-6">
                <nav aria-label="breadcrumb" class="theme-breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('home') }}">@lang('public.home')</a></li>
                        <li class="breadcrumb-item active">@lang('public.cart')</li>
                    </ol>
                </nav>
            </div>
        </div>
    </div>
</div>
<!-- breadcrumb End -->


<!--section start-->
<section class="cart-section section-b-space">
    <div class="container">
        @if(count($carts) > 0)
        <div class="row">
            <div class="col-sm-12 table-responsive-xs">
                <table class="table cart-table">
                    <thead>
                        <tr class="table-head">
                            <th scope="col">@lang('public.image')</th>
                            <th scope="col">@lang('public.product_name')</th>
                            <th scope="col">@lang('public.price')</th>
                            <th scope="col">@lang('public.action')</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($carts as $cart)
                            <tr>
                                <td>
                                    <a href="{{ route('front.product.details', encrypt($cart->id)) }}"><img src="{{ asset('images/products/' . $cart->image) }}" alt=""></a>
                                </td>
                                <td>
                                    <a href="{{ route('front.product.details', encrypt($cart->id)) }}">{{ $cart->product_name }}</a>
                                </td>
                                <td>
                                    <h2 class="cart-price">${{ number_format($cart->total_product_price, 2) }}</h2>
                                </td>
                                <td>
                                    <form action="{{ route('cart.delete', $cart->id) }}" method="POST">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-link"><i class="ti-close"></i></button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <div class="table-responsive-md">
                    <table class="table cart-table">
                        <tfoot>
                            <tr>
                                <td>@lang('public.total_price') :</td>
                                <td>
                                    <h2 id="total-price">${{ number_format($carts->sum('total_product_price'), 2) }}</h2>
                                </td>
                            </tr>
                        </tfoot>
                    </table>
                </div>
            </div>
        </div>
        <div class="row cart-buttons">
            <div class="col-6"><a href="{{ route('front.shop') }}" class="btn btn-solid">@lang('public.continue_shopping')</a></div>
            <div class="col-6"><a href="{{ route('cartPayment') }}" class="btn btn-solid">@lang('public.check_out')</a></div>
        </div>
        @else
        <br>
        <br>
        <!-- Start of Page Content -->
        <div class="page-content mb-10 pb-2">
            <div class="container">
                <div class="text-center" style="text-align: center; justify-items: center">
                    <h4 class="text-danger text-center font-size-lg">@lang('public.cart_empty')</h4>
                    <br>
                    <a class="button text-center btn btn-rounded btn-dark" href="{{route('front.shop')}}">@lang('public.continue_shopping')</a>
                </div>
            </div>
            <!-- End of Compare Table -->
        </div>
        <!-- End of Page Content -->
        @endif
    </div>
</section>
<!--section end-->
@endsection
