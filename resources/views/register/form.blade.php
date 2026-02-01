<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <title>Register</title>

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
                                Sign Up
                            </h3>
                        </div>

                        <div class="card-body">

                            {{-- validation 에러 --}}
                            @if($errors->any())
                                <div class="alert alert-danger">
                                    @foreach($errors->all() as $error)
                                        <div>{{ $error }}</div>
                                    @endforeach
                                </div>
                            @endif

                            <form method="POST" action="{{ route('register.store') }}">
                                @csrf

                                <div class="mb-3">
                                    <input type="text"
                                           name="uid"
                                           class="form-control"
                                           placeholder="아이디"
                                           required>
                                </div>

                                <div class="mb-3">
                                    <input type="text"
                                           name="name"
                                           class="form-control"
                                           placeholder="이름"
                                           required>
                                </div>

                                <div class="mb-3">
                                    <input type="password"
                                           name="pwd"
                                           class="form-control"
                                           placeholder="비밀번호"
                                           required>
                                </div>

                                <div class="mb-3">
                                    <input type="password"
                                           name="pwd_confirmation"
                                           class="form-control"
                                           placeholder="비밀번호 확인"
                                           required>
                                </div>

                                <div class="mb-3">
                                    <input type="email"
                                           name="email"
                                           class="form-control"
                                           placeholder="이메일 (선택)">
                                </div>

                                <div class="mb-3">
                                    <input type="text"
                                           name="phone"
                                           class="form-control"
                                           placeholder="전화번호 (선택)">
                                </div>

                                <div class="text-center">
                                    <button type="submit"
                                            class="btn bg-gradient-info w-100 mt-4">
                                        SIGN UP
                                    </button>
                                </div>
                            </form>
                        </div>

                        <div class="card-footer text-center pt-0">
                            <p class="mb-4 text-sm mx-auto">
                                이미 계정이 있나요?
                                <a href="{{ route('login.form') }}"
                                   class="text-info text-gradient font-weight-bold">
                                    로그인
                                </a>
                            </p>
                        </div>

                    </div>
                </div>

            </div>
        </div>
    </div>
</section>

</body>
</html>
