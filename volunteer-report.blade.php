<!DOCTYPE html>
<html lang="th">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>รายงานการบำเพ็ญประโยชน์ (StuA_605)</title>
    <!-- ใช้ Bootstrap 5 และ Font Sarabun เพื่อความสวยงาม -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Sarabun:wght@300;400;600&display=swap" rel="stylesheet">
    <style>
        body { font-family: 'Sarabun', sans-serif; background-color: #f8f9fa; }
        .form-paper {
            background: #fff;
            max-width: 900px;
            margin: 30px auto;
            padding: 40px 50px;
            box-shadow: 0 0 15px rgba(0,0,0,0.1);
            border-radius: 4px;
        }
        .form-label-inline { font-weight: 600; margin-right: 8px; }
        .photo-box {
            border: 1px solid #ced4da;
            padding: 15px;
            min-height: 220px;
            background-color: #fdfdfd;
            border-radius: 4px;
        }
        .staff-section {
            border: 1px solid #333;
            margin-top: 30px;
        }
        .staff-border-end { border-right: 1px solid #333; }
        .staff-border-top { border-top: 1px solid #333; }
    </style>
</head>
<body>

<div class="container">
    <div class="form-paper">
        <!-- ส่วนหัวกระดาษ -->
        <div class="row mb-3">
            <div class="col-3">
                <!-- ใส่โลโก้ มรภ.รำไพพรรณี -->
                <img src="{{ asset('images/rbru-logo.png') }}" alt="RBRU Logo" style="width: 80px;" onerror="this.style.display='none'">
            </div>
            <div class="col-6 text-center align-self-center">
                <h4 class="fw-bold mb-0">รายงานการบำเพ็ญประโยชน์</h4>
            </div>
            <div class="col-3 text-end small">
                <div>StuA_๖๐๕</div>
                <div>รายงานการบำเพ็ญประโยชน์</div>
            </div>
        </div>

        {{-- เริ่มต้นฟอร์มด้วย spatie/laravel-html --}}
        {{ html()->form('POST', route('volunteer.store'))->acceptsFiles()->open() }}

            <!-- วันที่ / เดือน / พ.ศ. -->
            <div class="row justify-content-end mb-3 g-2 align-items-center">
                <div class="col-auto">วันที่</div>
                <div class="col-2 col-md-1">
                    {{ html()->text('doc_day')->class('form-control form-control-sm text-center')->placeholder('วว') }}
                </div>
                <div class="col-auto">เดือน</div>
                <div class="col-4 col-md-3">
                    {{ html()->text('doc_month')->class('form-control form-control-sm')->placeholder('ระบุเดือน') }}
                </div>
                <div class="col-auto">พ.ศ.</div>
                <div class="col-3 col-md-2">
                    {{ html()->text('doc_year')->class('form-control form-control-sm text-center')->placeholder('2569') }}
                </div>
            </div>

            <!-- เรื่อง / เรียน -->
            <div class="mb-2">
                <span class="fw-bold">เรื่อง</span> &nbsp;&nbsp; ขออนุญาตรายงานผลการบำเพ็ญประโยชน์และขอความอนุเคราะห์บันทึกชั่วโมงกิจกรรม
            </div>
            <div class="mb-3">
                <span class="fw-bold">เรียน</span> &nbsp;&nbsp; ผู้อำนวยการกองพัฒนานักศึกษา
            </div>

            <!-- สิ่งที่ส่งมาด้วย -->
            <div class="mb-3">
                <div class="fw-bold mb-2">สิ่งที่ส่งมาด้วย</div>
                <div class="ms-4">
                    <div class="form-check mb-2">
                        {{ html()->checkbox('attachment_photo', false, 1)->class('form-check-input')->id('att_photo') }}
                        {{ html()->label('๑. ภาพถ่ายกิจกรรม', 'att_photo')->class('form-check-label') }}
                    </div>
                    <div class="row g-2 align-items-center">
                        <div class="col-auto">
                            <div class="form-check mb-0">
                                {{ html()->checkbox('attachment_other', false, 1)->class('form-check-input')->id('att_other') }}
                                {{ html()->label('๒. หลักฐานอื่นๆ', 'att_other')->class('form-check-label') }}
                            </div>
                        </div>
                        <div class="col-md-6">
                            {{ html()->text('attachment_other_detail')->class('form-control form-control-sm')->placeholder('ระบุหลักฐานอื่นๆ (ถ้ามี)') }}
                        </div>
                    </div>
                </div>
            </div>

            <hr class="my-4">

            <!-- ข้อมูลนักศึกษา -->
            <div class="row g-3 mb-3">
                <div class="col-md-7">
                    {{ html()->label('ด้วย ข้าพเจ้า (นาย,นางสาว)', 'student_name')->class('form-label fw-bold') }}
                    {{ html()->text('student_name')->class('form-control')->placeholder('ชื่อ - นามสกุล')->required() }}
                </div>
                <div class="col-md-5">
                    {{ html()->label('รหัสนักศึกษา', 'student_id')->class('form-label fw-bold') }}
                    {{ html()->text('student_id')->class('form-control')->placeholder('รหัสนักศึกษา')->required() }}
                </div>
                <div class="col-md-4">
                    {{ html()->label('คณะ', 'faculty')->class('form-label fw-bold') }}
                    {{ html()->text('faculty')->class('form-control')->required() }}
                </div>
                <div class="col-md-4">
                    {{ html()->label('สาขาวิชา', 'major')->class('form-label fw-bold') }}
                    {{ html()->text('major')->class('form-control')->required() }}
                </div>
                <div class="col-md-4">
                    {{ html()->label('โทรศัพท์มือถือ', 'phone')->class('form-label fw-bold') }}
                    {{ html()->text('phone')->class('form-control')->placeholder('08X-XXX-XXXX')->required() }}
                </div>
            </div>

            <!-- ข้อมูลการบำเพ็ญประโยชน์ -->
            <div class="row g-3 mb-3">
                <div class="col-md-12">
                    {{ html()->label('ได้บำเพ็ญประโยชน์ ณ (สถานที่)', 'location')->class('form-label fw-bold') }}
                    {{ html()->text('location')->class('form-control')->required() }}
                </div>
                <div class="col-md-4">
                    {{ html()->label('ในวันที่', 'activity_date')->class('form-label fw-bold') }}
                    {{ html()->date('activity_date')->class('form-control')->required() }}
                </div>
                <div class="col-md-4">
                    {{ html()->label('ตั้งแต่เวลา', 'start_time')->class('form-label fw-bold') }}
                    {{ html()->time('start_time')->class('form-control')->required() }}
                </div>
                <div class="col-md-4">
                    {{ html()->label('รวมเป็น (ชม.)', 'total_hours')->class('form-label fw-bold') }}
                    {{ html()->number('total_hours')->class('form-control')->attribute('step', '0.5')->attribute('min', '0')->required() }}
                </div>
            </div>

            <!-- ลักษณะกิจกรรม/งานที่ได้รับมอบหมาย -->
            <div class="mb-3">
                <label class="form-label fw-bold">ซึ่งมีลักษณะกิจกรรม/งานที่ได้รับมอบหมายให้ปฏิบัติ</label>
                <div class="row g-2">
                    <div class="col-md-6">
                        <div class="input-group input-group-sm">
                            <span class="input-group-text">(๑)</span>
                            {{ html()->text('task_1')->class('form-control')->placeholder('ระบุงานที่ 1')->required() }}
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="input-group input-group-sm">
                            <span class="input-group-text">(๒)</span>
                            {{ html()->text('task_2')->class('form-control')->placeholder('ระบุงานที่ 2') }}
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="input-group input-group-sm">
                            <span class="input-group-text">(๓)</span>
                            {{ html()->text('task_3')->class('form-control')->placeholder('ระบุงานที่ 3') }}
                        </div>
                    </div>
                    <div class="col-md-6 align-self-center small">
                        ทั้งนี้ ข้าพเจ้าได้แนบหลักฐานเป็นภาพถ่าย ดังภาพ
                    </div>
                </div>
            </div>

            <!-- ช่องอัปโหลดภาพถ่ายที่ 1 และ 2 -->
            <div class="row g-3 mb-4">
                <div class="col-md-6">
                    <div class="photo-box">
                        <div class="fw-bold mb-2">ภาพที่ ๑</div>
                        {{ html()->file('photo_1')->class('form-control form-control-sm')->attribute('accept', 'image/*') }}
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="photo-box">
                        <div class="fw-bold mb-2">ภาพที่ ๒</div>
                        {{ html()->file('photo_2')->class('form-control form-control-sm')->attribute('accept', 'image/*') }}
                    </div>
                </div>
            </div>

            <!-- การรับรอง -->
            <div class="mb-4">
                <p class="ms-4">ข้าพเจ้าขอรับรองว่า การบำเพ็ญประโยชน์ของนักศึกษา ได้ดำเนินกิจกรรม ดังกล่าวจริง</p>
                <div class="row text-center mt-4 g-4">
                    <div class="col-md-6">
                        <div class="mb-2">(ลงชื่อ)..............................................นักศึกษา</div>
                        <div class="d-flex justify-content-center align-items-center gap-1">
                            <span>(</span>
                            {{ html()->text('student_sign_name')->class('form-control form-control-sm text-center w-50')->placeholder('ชื่อ-นามสกุล') }}
                            <span>)</span>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-2">(ลงชื่อ)..............................................ผู้ควบคุม/ผู้รับรอง</div>
                        <div class="d-flex justify-content-center align-items-center gap-1 mb-2">
                            <span>(</span>
                            {{ html()->text('supervisor_name')->class('form-control form-control-sm text-center w-50')->placeholder('ชื่อ-นามสกุล') }}
                            <span>)</span>
                        </div>
                        <div class="d-flex justify-content-center align-items-center gap-2">
                            <span>ตำแหน่ง</span>
                            {{ html()->text('supervisor_position')->class('form-control form-control-sm w-50')->placeholder('ระบุตำแหน่ง') }}
                        </div>
                    </div>
                </div>
            </div>

            <!-- ส่วนนี้สำหรับเจ้าหน้าที่กองพัฒนานักศึกษา เท่านั้น -->
            <div class="mt-5">
                <h6 class="fw-bold">ส่วนนี้สำหรับเจ้าหน้าที่กองพัฒนานักศึกษา เท่านั้น</h6>
                <div class="staff-section row g-0">
                    <!-- คอลัมน์ซ้าย -->
                    <div class="col-md-6 staff-border-end">
                        <!-- 1. ผู้รับผิดชอบงานกิจกรรมนักศึกษา -->
                        <div class="p-3">
                            <div class="fw-bold mb-2">๑. ผู้รับผิดชอบงานกิจกรรมนักศึกษา</div>
                            <div class="mb-2">
                                {{ html()->label('ความเห็น', 'officer_comment')->class('form-label small mb-1') }}
                                {{ html()->textarea('officer_comment')->class('form-control form-control-sm')->rows(2) }}
                            </div>
                            <div class="text-center mt-3 small">
                                <div class="mb-1">ลงชื่อ..................................................</div>
                                <div class="mb-1">(..................................................)</div>
                                <div>วันที่........../................../..........</div>
                            </div>
                        </div>

                        <!-- การปฏิบัติงาน -->
                        <div class="p-3 staff-border-top">
                            <div class="fw-bold mb-2">การปฏิบัติงาน</div>
                            <div class="form-check">
                                {{ html()->radio('record_status', false, 'recorded')->class('form-check-input')->id('status_recorded') }}
                                {{ html()->label('บันทึกเข้าระบบแล้ว', 'status_recorded')->class('form-check-label small') }}
                            </div>
                            <div class="form-check mb-2">
                                {{ html()->radio('record_status', false, 'failed')->class('form-check-input')->id('status_failed') }}
                                {{ html()->label('ไม่สามารถบันทึกข้อมูลเข้าระบบได้ เนื่องจาก', 'status_failed')->class('form-check-label small') }}
                            </div>
                            {{ html()->text('record_failed_reason')->class('form-control form-control-sm mb-3')->placeholder('ระบุเหตุผล') }}

                            <div class="text-center small">
                                <div class="mb-1">ลงชื่อ..................................................</div>
                                <div class="mb-1">(..................................................)</div>
                                <div>วันที่........../................../..........</div>
                            </div>
                        </div>
                    </div>

                    <!-- คอลัมน์ขวา -->
                    <div class="col-md-6 p-3 d-flex flex-column justify-content-between">
                        <div>
                            <div class="fw-bold mb-2">๒. ผู้อำนวยการกองพัฒนานักศึกษา</div>
                            <div class="mb-2">
                                {{ html()->label('ความเห็น', 'director_comment')->class('form-label small mb-1') }}
                                {{ html()->textarea('director_comment')->class('form-control form-control-sm')->rows(2) }}
                            </div>
                            <div class="form-check">
                                {{ html()->radio('approval_status', false, 'approved')->class('form-check-input')->id('app_yes') }}
                                {{ html()->label('อนุญาต', 'app_yes')->class('form-check-label small') }}
                            </div>
                            <div class="form-check mb-2">
                                {{ html()->radio('approval_status', false, 'rejected')->class('form-check-input')->id('app_no') }}
                                {{ html()->label('ไม่อนุญาต เนื่องจาก', 'app_no')->class('form-check-label small') }}
                            </div>
                            {{ html()->textarea('reject_reason')->class('form-control form-control-sm')->rows(2)->placeholder('ระบุเหตุผล') }}
                        </div>

                        <div class="text-center mt-4 small">
                            <div class="mb-1">ลงชื่อ..................................................</div>
                            <div class="mb-1">(..................................................)</div>
                            <div class="mb-1">ตำแหน่ง..................................................</div>
                            <div>วันที่........../................../..........</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- ปุ่มส่งฟอร์ม -->
            <div class="text-center mt-4">
                {{ html()->submit('บันทึกและส่งรายงาน')->class('btn btn-primary px-5') }}
                {{ html()->reset('ล้างข้อมูล')->class('btn btn-outline-secondary ms-2') }}
            </div>

        {{ html()->form()->close() }}
    </div>
</div>

</body>
</html>