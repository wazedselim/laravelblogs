@extends('layouts.dashboard')

@section('content')
     <!-- Content wrapper -->
     <div class="content-wrapper">
        <!-- Content -->
        <div class="container-xxl flex-grow-1 container-p-y">

            <div class="row mb-6 order-0">
                <div class="col-md-12">
                    <ul class="nav nav-pills mb-3" id="pills-tab" role="tablist">
                        <li class="nav-item" role="presentation">
                          <button class="nav-link active" id="pills-home-tab" data-bs-toggle="pill" data-bs-target="#pills-home" type="button" role="tab" aria-controls="pills-home" aria-selected="true">Site Settings</button>
                        </li>
                        <li class="nav-item" role="presentation">
                          <button class="nav-link" id="pills-profile-tab" data-bs-toggle="pill" data-bs-target="#pills-profile" type="button" role="tab" aria-controls="pills-profile" aria-selected="false">Email Settings</button>
                        </li>
                    </ul>
                    <form enctype="multipart/form-data" method="POST" action="{{ route('settings.update') }}">
                        @csrf
                        @method('POST')
                        <div class="tab-content bg-white rounded" id="pills-tabContent">
                            <div class="tab-pane fade show active" id="pills-home" role="tabpanel" aria-labelledby="pills-home-tab">
                                <div class="d-flex justify-content-start">
                                    <div>
                                        <div class="mb-4">
                                            <p> <img width="100px" src="{{asset('storage/'.$settings->logo)}}" alt=""></p>
                                            <label for="formFile" class="form-label">Logo</label>
                                            <input class="form-control mt-4" type="file" name="logo" id="formFile">
                                        </div>
                                    </div>
                                    <div class="px-10">
                                        <div class="mb-4">
                                            <p> <img width="40px" src="{{asset('storage/'.$settings->favicon)}}" alt=""></p>
                                            <label for="formFile" class="form-label">Favicon</label>
                                            <input class="form-control" type="file" name="favicon" id="formFile">
                                        </div>
                                    </div>
                                </div>

                                <div class="mb-4">
                                    <label class="form-label">Application Name</label>
                                    <input type="text" class="form-control" name="site_name" value="{{ old('site_name', $settings->site_name ?? '') }}">
                                </div>

                                <div class="mb-4">
                                    <label class="form-label">Application Title</label>
                                    <input type="text" class="form-control" name="site_title" value="{{ old('site_title', $settings->site_title ?? '') }}">
                                </div>
                            </div>
                            <div class="tab-pane fade" id="pills-profile" role="tabpanel" aria-labelledby="pills-profile-tab">
                                <div class="mb-4">
                                    <label class="form-label">SMTP Host</label>
                                    <input type="text" class="form-control" name="smtp_host" value="{{ old('smtp_host', $settings->smtp_host ?? '') }}">
                                </div>

                                <div class="mb-4">
                                    <label class="form-label">SMTP User</label>
                                    <input type="text" class="form-control" name="smtp_user" value="{{ old('smtp_user', $settings->smtp_user ?? '') }}">
                                </div>

                                <div class="mb-4">
                                    <label class="form-label">SMTP Password</label>
                                    <input type="text" class="form-control" name="smtp_password" value="{{ old('smtp_password', $settings->smtp_password ?? '') }}">
                                </div>

                                <div class="mb-4">
                                    <label class="form-label">SMTP Port</label>
                                    <input type="text" class="form-control" name="smtp_port" value="{{ old('smtp_port', $settings->smtp_port ?? '') }}">
                                </div>

                                <div class="mb-4">
                                    <label class="form-label">SMTP Encription</label>
                                    <select name="smtp_encryption" class="form-select" id="exampleFormControlSelect1" aria-label="Default select example">
                                        <option value="ssl">SSL</option>
                                        <option value="tls">TLS</option>
                                    </select>
                                </div>
                            </div>

                            <button type="submit" class="btn btn-primary mt-3">Submit</button>
                        </div>
                </form>
                </div>
            </div>
        </div>
        <!-- / Content -->

        <!-- Footer -->
        <footer class="content-footer footer bg-footer-theme">
          <div class="container-xxl">
            <div
              class="footer-container d-flex align-items-center justify-content-between py-4 flex-md-row flex-column">
              <div class="mb-2 mb-md-0">
                ©
                <script>
                  document.write(new Date().getFullYear());
                </script>
                , made with ❤️ by
                <a href="https://themeselection.com" target="_blank" class="footer-link">ThemeSelection</a>
              </div>
              <div class="d-none d-lg-inline-block">
                <a
                  href="https://themeselection.com/item/category/admin-templates/"
                  target="_blank"
                  class="footer-link me-4"
                  >Admin Templates</a
                >

                <a href="https://themeselection.com/license/" class="footer-link me-4" target="_blank">License</a>
                <a
                  href="https://themeselection.com/item/category/bootstrap-admin-templates/"
                  target="_blank"
                  class="footer-link me-4"
                  >Bootstrap Dashboard</a
                >

                <a
                  href="https://demos.themeselection.com/sneat-bootstrap-html-admin-template/documentation/"
                  target="_blank"
                  class="footer-link me-4"
                  >Documentation</a
                >

                <a
                  href="https://github.com/themeselection/sneat-bootstrap-html-admin-template-free/issues"
                  target="_blank"
                  class="footer-link"
                  >Support</a
                >
              </div>
            </div>
          </div>
        </footer>
        <!-- / Footer -->

        <div class="content-backdrop fade"></div>
      </div>
      <!-- Content wrapper -->
@endsection
