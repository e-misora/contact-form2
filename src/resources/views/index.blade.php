@extends('layouts.app')

@section('css')
<link rel="stylesheet" href="{{asset('css/index.css')}}">
@endsection

@section('content')
    <div class="contact-form__content">
        <div class="contact-form__header">
            <h2 class="contact-form__ttl">お問い合わせ</h2>
        </div>
        <form class="form" action="/contact/confirm" method="post">
            @csrf
                <div class="form__group">
                    <div class="form__group-ttl">
                        <span class="form__label-item">お名前</span>
                        <span class="form__label-required">必須</span>
                    </div>
                    <div class="form__group-input">
                        <input  class="form__input-txt" type="text" name="name" placeholder="テスト太郎">
                    </div>
                </div>
                <div class="form__group">
                    <div class="form__group-ttl">
                        <span class="form__label-item">メールアドレス</span>
                        <span class="form__label-required">必須</span>
                    </div>
                    <div class="form__group-input">
                        <input  class="form__input-txt" type="email" name="email" placeholder="test@example.com">
                    </div>
                </div>
                <div class="form__group">
                    <div class="form__group-ttl">
                        <span class="form__label-item">電話番号</span>
                        <span class="form__label-required">必須</span>
                    </div>
                    <div class="form__group-input">
                        <input  class="form__input-txt" type="tel" name="tel" placeholder="09012345678">
                    </div>
                </div>
                <div class="form__group">
                    <div class="form__group-ttl">
                        お問い合わせ内容
                    </div>
                    <div class="form__group-input">
                        <textarea  class="form__input-content" name="content" placeholder="資料をいただきたいです"></textarea>
                    </div>
                </div>
                <div class="form-button">
                    <button class="form-button__submit" type="submit">送信</button>
                </div>
        </form>

    </div>
@endsection