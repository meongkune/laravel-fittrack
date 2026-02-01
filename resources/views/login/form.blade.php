<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <title>Login</title>

    <link rel="stylesheet" href="{{ asset('softui/css/soft-ui-dashboard.css') }}">
</head>
<body class="bg-gray-100">

<section>
    <div class="page-header section-height-75">
        <div class="container">
            <div class="row">

                <div class="col-xl-4 col-lg-5 col-md-6 d-flex flex-column mx-auto">
                    <div class="card card-plain mt-8">

                        <div class="card-header pb-0 text-left bg-transparent">
                            <h3 class="font-weight-bolder text-info text-gradient">
                                Welcome back
                            </h3>
                            <p class="mb-0">로그인 해주세요</p>
                        </div>

                        <div class="card-body">

                            {{-- 에러 메시지 --}}
                            @if(session('error'))
                                <div class="alert alert-danger">
                                    {{ session('error') }}
                                </div>
                            @endif

                            <form method="POST" action="{{ route('login.check') }}">
                                @csrf

                                <div class="mb-3">
                                    <label>아이디</label>
                                    <input type="text"
                                           name="uid"
                                           class="form-control"
                                           placeholder="아이디"
                                           required>
                                           <small class="text-muted">
    체험용 계정이 준비되어 있어요 🙂
  </small>
                                </div>

                                <div class="mb-3">
                                    <label>비밀번호</label>
                                    <input type="password"
                                           name="pwd"
                                           class="form-control"
                                           placeholder="비밀번호"
                                           required>
                                 <small class="text-muted">
    예시: induk / 1234
  </small>
                                        </div>

                                <div class="text-center">
                                    <button type="submit"
                                            class="btn bg-gradient-info w-100 mt-4">
                                        SIGN IN
                                    </button>
                                </div>
                            </form>
                        </div>

                        <div class="card-footer text-center pt-0">
                            <p class="mb-4 text-sm mx-auto">
                                계정이 없으신가요?
                                <a href="{{ route('register.form') }}"
                                   class="text-info text-gradient font-weight-bold">
                                    회원가입
                                </a>
                            </p>
                        </div>

                    </div>
                </div>

                {{-- 오른쪽 이미지 --}}
                <div class="col-md-6">
                    <div class="oblique position-absolute top-0 h-100 d-md-block d-none me-n8">
                        <div class="oblique-image bg-cover position-absolute fixed-top ms-auto h-100 z-index-0 ms-n6"
                             style="background-image:url('{{ asset('softui/img/curved-images/curved6.jpg') }}')">
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </div>
</section>

<script src="{{ asset('softui/js/soft-ui-dashboard.js') }}"></script>
</body>
</html>
