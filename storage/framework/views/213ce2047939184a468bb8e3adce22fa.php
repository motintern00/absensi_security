

<?php $__env->startSection('title', 'Absensi Security GPA'); ?>

<?php $__env->startSection('content'); ?>
<div x-data="attendanceApp()" x-init="init()" class="min-h-screen py-6 px-4 sm:px-6 lg:px-8">
    
    <header class="max-w-5xl mx-auto mb-8">
        <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-6">
            <div class="flex items-center gap-4">
                <div class="w-14 h-14 bg-gradient-to-br from-security-500 to-security-700 rounded-2xl flex items-center justify-center shadow-glow border border-white/10">
                    <svg class="w-8 h-8 text-white" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                    </svg>
                </div>
                <div>
                    <p class="text-indigo-300 text-xs font-semibold uppercase tracking-widest mb-0.5">GPA Security Division</p>
                    <h1 class="text-2xl sm:text-3xl font-extrabold text-white tracking-tight">Sistem Absensi Digital</h1>
                    <p class="text-indigo-200/80 text-sm mt-0.5">Departemen Security GPA</p>
                </div>
            </div>
            <div class="bg-white/10 backdrop-blur-md rounded-2xl px-6 py-4 border border-white/10 text-right">
                <div class="text-3xl sm:text-4xl font-bold text-white tabular-nums tracking-tight" x-text="currentTime"></div>
                <div class="text-indigo-200 text-sm mt-0.5" x-text="currentDate"></div>
            </div>
        </div>
    </header>

    
    <div class="max-w-5xl mx-auto mb-6">
        <div x-show="shiftStatus"
             :class="shiftAllowed ? 'bg-emerald-500/15 border-emerald-400/40' : 'bg-red-500/15 border-red-400/40'"
             class="rounded-2xl border px-5 py-4 flex items-center gap-4 shadow-card">
            <div :class="shiftAllowed ? 'bg-emerald-400 shadow-[0_0_12px_rgba(52,211,153,0.6)]' : 'bg-red-400 shadow-[0_0_12px_rgba(248,113,113,0.6)]'"
                 class="w-3 h-3 rounded-full pulse-dot flex-shrink-0"></div>
            <div class="flex-1">
                <p class="text-white font-semibold text-sm" x-text="shiftMessage"></p>
                <p x-show="shiftInfo" class="text-indigo-200/70 text-xs mt-1">
                    <span class="font-medium text-indigo-200" x-text="shiftInfo?.name"></span>
                    <span x-show="shiftInfo?.start"> &bull; Mulai <span x-text="shiftInfo?.start"></span> &bull; Batas <span x-text="shiftInfo?.deadline"></span></span>
                </p>
            </div>
            <div x-show="shiftAllowed" class="hidden sm:block">
                <span class="px-3 py-1 bg-emerald-500/20 text-emerald-300 text-xs font-semibold rounded-full border border-emerald-400/30">AKTIF</span>
            </div>
            <div x-show="!shiftAllowed && shiftStatus" class="hidden sm:block">
                <span class="px-3 py-1 bg-red-500/20 text-red-300 text-xs font-semibold rounded-full border border-red-400/30">TUTUP</span>
            </div>
        </div>
    </div>

    
    <div class="max-w-5xl mx-auto mb-6">
        <div class="flex items-center justify-center gap-2 sm:gap-0 sm:justify-between">
            <template x-for="(step, i) in steps" :key="i">
                <div class="flex items-center">
                    <div class="flex flex-col items-center">
                        <div :class="step.done ? 'bg-emerald-500 text-white' : step.active ? 'bg-security-600 text-white ring-4 ring-security-500/30' : 'bg-white/10 text-indigo-300'"
                             class="w-9 h-9 rounded-full flex items-center justify-center text-sm font-bold transition-all duration-300">
                            <span x-show="!step.done" x-text="i + 1"></span>
                            <svg x-show="step.done" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2.5" d="M5 13l4 4L19 7"/>
                            </svg>
                        </div>
                        <span class="text-[10px] sm:text-xs text-indigo-200/70 mt-1.5 font-medium hidden sm:block" x-text="step.label"></span>
                    </div>
                    <div x-show="i < steps.length - 1" class="w-8 sm:w-24 h-0.5 mx-1 sm:mx-2 bg-white/10"></div>
                </div>
            </template>
        </div>
    </div>

    <div class="max-w-5xl mx-auto grid grid-cols-1 lg:grid-cols-5 gap-6">
        
        <div class="lg:col-span-3 glass-card rounded-2xl shadow-card p-6 sm:p-8">
            <div class="flex items-center gap-3 mb-6 pb-4 border-b border-gray-100">
                <div class="w-10 h-10 bg-security-100 rounded-xl flex items-center justify-center">
                    <svg class="w-5 h-5 text-security-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                    </svg>
                </div>
                <div>
                    <h2 class="text-lg font-bold text-gray-900">Form Absensi</h2>
                    <p class="text-gray-500 text-xs">Lengkapi data kehadiran Anda</p>
                </div>
            </div>

            
            <div class="mb-5">
                <label class="block text-sm font-semibold text-gray-700 mb-2">Nama Satpam <span class="text-red-500">*</span></label>
                <div class="relative">
                    <select x-model="selectedEmployeeId"
                            @change="loadEmployee()"
                            class="w-full appearance-none px-4 py-3.5 pr-10 border border-gray-200 rounded-xl focus:ring-2 focus:ring-security-500 focus:border-security-500 transition bg-white text-gray-800 font-medium">
                        <option value="">-- Pilih Nama --</option>
                        <?php $__currentLoopData = $employees; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $employee): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <option value="<?php echo e($employee->id); ?>"><?php echo e($employee->name); ?> (<?php echo e($employee->employee_code); ?>)</option>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </select>
                    <svg class="absolute right-3 top-1/2 -translate-y-1/2 w-5 h-5 text-gray-400 pointer-events-none" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"/>
                    </svg>
                </div>
            </div>

            
            <div class="mb-5">
                <label class="block text-sm font-semibold text-gray-700 mb-2">Departemen</label>
                <div class="w-full px-4 py-3.5 bg-gradient-to-r from-security-50 to-indigo-50 border border-security-100 rounded-xl text-gray-800 font-semibold flex items-center gap-2">
                    <svg class="w-4 h-4 text-security-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"/>
                    </svg>
                    <span x-show="!selectedDepartment" class="text-gray-400 font-normal">Pilih nama terlebih dahulu</span>
                    <span x-show="selectedDepartment" x-text="selectedDepartment" class="text-security-700"></span>
                </div>
            </div>

            
            <div class="mb-6">
                <label class="block text-sm font-semibold text-gray-700 mb-2">Status Lokasi GPS <span class="text-red-500">*</span></label>
                <div :class="{
                    'bg-gray-50 border-gray-200': gpsStatus === 'loading',
                    'bg-emerald-50 border-emerald-200': gpsStatus === 'success',
                    'bg-red-50 border-red-200': gpsStatus === 'error'
                }" class="px-4 py-3.5 border rounded-xl flex items-center gap-3">
                    <template x-if="gpsStatus === 'loading'">
                        <svg class="w-5 h-5 text-gray-400 animate-spin flex-shrink-0" fill="none" viewBox="0 0 24 24">
                            <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                            <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                        </svg>
                    </template>
                    <template x-if="gpsStatus === 'success'">
                        <svg class="w-5 h-5 text-emerald-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                        </svg>
                    </template>
                    <template x-if="gpsStatus === 'error'">
                        <svg class="w-5 h-5 text-red-500 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
                        </svg>
                    </template>
                    <div class="flex-1">
                        <span :class="{
                            'text-gray-500': gpsStatus === 'loading',
                            'text-emerald-700': gpsStatus === 'success',
                            'text-red-700': gpsStatus === 'error'
                        }" class="text-sm font-medium" x-text="gpsMessage"></span>
                    </div>
                    <button x-show="gpsStatus === 'error'" @click="getLocation()"
                            class="text-xs font-semibold text-security-600 hover:text-security-700 px-2 py-1 rounded-lg hover:bg-security-50 transition">
                        Coba Lagi
                    </button>
                </div>
            </div>

            
            <button @click="submitAttendance()"
                    :disabled="!canSubmit || isSubmitting"
                    :class="canSubmit && !isSubmitting ? 'bg-gradient-to-r from-security-600 to-security-700 hover:from-security-700 hover:to-security-800 shadow-lg shadow-security-600/30 hover:shadow-security-600/50 hover:-translate-y-0.5' : 'bg-gray-200 cursor-not-allowed text-gray-400'"
                    class="w-full py-4 rounded-xl text-white font-bold text-lg transition-all duration-200 flex items-center justify-center gap-2">
                <template x-if="isSubmitting">
                    <svg class="w-5 h-5 animate-spin" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4z"></path>
                    </svg>
                </template>
                <svg x-show="canSubmit && !isSubmitting" class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                <span x-text="isSubmitting ? 'Memproses Absensi...' : 'Absen Sekarang'"></span>
            </button>

            <p class="text-center text-gray-400 text-xs mt-4">
                Pastikan Anda berada dalam radius <?php echo e(config('attendance.office_radius_meters')); ?>m dari kantor
            </p>
        </div>

        
        <div class="lg:col-span-2 glass-card rounded-2xl shadow-card p-6 sm:p-8">
            <div class="flex items-center gap-3 mb-6 pb-4 border-b border-gray-100">
                <div class="w-10 h-10 bg-security-100 rounded-xl flex items-center justify-center">
                    <svg class="w-5 h-5 text-security-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 13a3 3 0 11-6 0 3 3 0 016 0z"/>
                    </svg>
                </div>
                <div>
                    <h2 class="text-lg font-bold text-gray-900">Foto Bukti</h2>
                    <p class="text-gray-500 text-xs">Ambil foto wajah Anda</p>
                </div>
            </div>

            <div class="relative aspect-[4/3] bg-gray-900 rounded-2xl overflow-hidden mb-4 ring-2 ring-gray-100">
                <video x-ref="video" autoplay playsinline muted
                       class="w-full h-full object-cover mirror"
                       :class="cameraActive ? 'block' : 'hidden'"></video>
                <canvas x-ref="canvas" class="hidden"></canvas>

                <div x-show="!cameraActive && !capturedPhoto" class="absolute inset-0 flex flex-col items-center justify-center text-gray-500 bg-gray-900">
                    <div class="w-20 h-20 rounded-full border-2 border-dashed border-gray-600 flex items-center justify-center mb-3">
                        <svg class="w-10 h-10 opacity-40" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 9a2 2 0 012-2h.93a2 2 0 001.664-.89l.812-1.22A2 2 0 0110.07 4h3.86a2 2 0 011.664.89l.812 1.22A2 2 0 0018.07 7H19a2 2 0 012 2v9a2 2 0 01-2 2H5a2 2 0 01-2-2V9z"/>
                        </svg>
                    </div>
                    <p class="text-sm font-medium">Kamera belum aktif</p>
                </div>

                <img x-show="capturedPhoto" :src="capturedPhoto" class="w-full h-full object-cover" alt="Foto absensi">

                <div x-show="cameraActive && !capturedPhoto" class="absolute inset-4 border-2 border-white/30 rounded-xl pointer-events-none"></div>

                <div x-show="cameraActive && !capturedPhoto" class="absolute bottom-3 left-3 right-3">
                    <div class="bg-black/70 backdrop-blur-sm rounded-xl px-3 py-2 text-white text-xs text-center font-medium">
                        Posisikan wajah di tengah frame
                    </div>
                </div>

                <div x-show="capturedPhoto" class="absolute top-3 right-3">
                    <span class="px-2.5 py-1 bg-emerald-500 text-white text-xs font-bold rounded-lg shadow">&#10003; Foto OK</span>
                </div>
            </div>

            <div class="flex gap-3">
                <button @click="startCamera()"
                        x-show="!cameraActive && !capturedPhoto"
                        class="flex-1 py-3 bg-security-600 text-white rounded-xl font-semibold hover:bg-security-700 transition shadow-md">
                    Aktifkan Kamera
                </button>
                <button @click="capturePhoto()"
                        x-show="cameraActive && !capturedPhoto"
                        class="flex-1 py-3 bg-emerald-600 text-white rounded-xl font-semibold hover:bg-emerald-700 transition shadow-md">
                    Ambil Foto
                </button>
                <button @click="retakePhoto()"
                        x-show="capturedPhoto"
                        class="flex-1 py-3 bg-gray-100 text-gray-700 rounded-xl font-semibold hover:bg-gray-200 transition">
                    Ulangi Foto
                </button>
            </div>
        </div>
    </div>

    
    <div class="max-w-5xl mx-auto mt-6">
        <div class="bg-white/5 backdrop-blur-sm rounded-2xl border border-white/10 p-5">
            <h3 class="text-white font-semibold text-sm mb-3 flex items-center gap-2">
                <svg class="w-4 h-4 text-indigo-300" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
                Jadwal Shift (7 Jam)
            </h3>
            <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
                <div class="bg-white/5 rounded-xl px-4 py-3 border border-white/5">
                    <p class="text-indigo-300 text-xs font-semibold">Shift Pagi</p>
                    <p class="text-white font-bold text-sm mt-0.5">07:00 &ndash; 14:00</p>
                </div>
                <div class="bg-white/5 rounded-xl px-4 py-3 border border-white/5">
                    <p class="text-indigo-300 text-xs font-semibold">Shift Siang</p>
                    <p class="text-white font-bold text-sm mt-0.5">14:00 &ndash; 21:00</p>
                </div>
                <div class="bg-white/5 rounded-xl px-4 py-3 border border-white/5">
                    <p class="text-indigo-300 text-xs font-semibold">Shift Malam</p>
                    <p class="text-white font-bold text-sm mt-0.5">21:00 &ndash; 04:00</p>
                </div>
            </div>
            <p class="text-indigo-300/60 text-xs mt-3">Toleransi keterlambatan: <?php echo e(config('attendance.late_tolerance_minutes')); ?> menit setelah jam mulai shift</p>
        </div>
    </div>

    
    <div x-show="showSuccess" x-cloak
         class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-black/60 backdrop-blur-sm"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100">
        <div class="bg-white rounded-2xl shadow-2xl p-8 max-w-md w-full text-center" @click.away="showSuccess = false">
            <div class="w-20 h-20 bg-emerald-100 rounded-full flex items-center justify-center mx-auto mb-5 ring-4 ring-emerald-50">
                <svg class="w-10 h-10 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7"/>
                </svg>
            </div>
            <h3 class="text-2xl font-extrabold text-gray-900 mb-2">Absensi Berhasil!</h3>
            <p class="text-gray-500 mb-5" x-text="successMessage"></p>
            <div x-show="successData" class="bg-gradient-to-br from-gray-50 to-indigo-50 rounded-2xl p-5 text-left text-sm space-y-3 mb-6 border border-gray-100">
                <div class="flex justify-between items-center"><span class="text-gray-500">Nama</span><span class="font-bold text-gray-900" x-text="successData?.employee_name"></span></div>
                <div class="flex justify-between items-center"><span class="text-gray-500">Departemen</span><span class="font-bold text-security-700" x-text="successData?.department"></span></div>
                <div class="flex justify-between items-center"><span class="text-gray-500">Waktu</span><span class="font-bold text-gray-900" x-text="successData?.check_in_time"></span></div>
                <div class="flex justify-between items-center">
                    <span class="text-gray-500">Status</span>
                    <span class="font-bold px-2.5 py-0.5 rounded-full text-xs"
                          :class="successData?.status === 'Tepat Waktu' ? 'bg-emerald-100 text-emerald-700' : 'bg-amber-100 text-amber-700'"
                          x-text="successData?.status"></span>
                </div>
            </div>
            <button @click="resetForm()" class="w-full py-3.5 bg-gradient-to-r from-security-600 to-security-700 text-white rounded-xl font-bold hover:from-security-700 hover:to-security-800 transition shadow-lg">
                Selesai
            </button>
        </div>
    </div>

    
    <div x-show="showError" x-cloak
         x-transition:enter="transition ease-out duration-300 transform"
         x-transition:enter-start="translate-y-2 opacity-0"
         x-transition:enter-end="translate-y-0 opacity-100"
         class="fixed bottom-6 right-6 z-50 max-w-sm">
        <div class="bg-red-600 text-white px-6 py-4 rounded-2xl shadow-2xl flex items-start gap-3 border border-red-500">
            <svg class="w-5 h-5 mt-0.5 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
            </svg>
            <div>
                <p class="font-bold">Gagal Absensi</p>
                <p class="text-sm text-red-100 mt-1" x-text="errorMessage"></p>
            </div>
            <button @click="showError = false" class="ml-auto text-red-200 hover:text-white text-xl leading-none">&times;</button>
        </div>
    </div>

    
    <footer class="max-w-5xl mx-auto mt-10 text-center pb-4">
        <p class="text-indigo-300/50 text-sm">&copy; <?php echo e(date('Y')); ?> Security GPA &mdash; Sistem Absensi Digital v1.0</p>
    </footer>
</div>

<style>
    .mirror { transform: scaleX(-1); }
</style>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
function attendanceApp() {
    return {
        selectedEmployeeId: '',
        selectedDepartment: '',
        currentTime: '',
        currentDate: '',
        gpsStatus: 'loading',
        gpsMessage: 'Mengambil lokasi GPS...',
        latitude: null,
        longitude: null,
        cameraActive: false,
        capturedPhoto: null,
        cameraStream: null,
        shiftStatus: false,
        shiftAllowed: false,
        shiftMessage: 'Memeriksa status shift...',
        shiftInfo: null,
        isSubmitting: false,
        showSuccess: false,
        showError: false,
        successMessage: '',
        successData: null,
        errorMessage: '',

        get steps() {
            return [
                { label: 'Pilih Nama', done: !!this.selectedEmployeeId, active: !this.selectedEmployeeId },
                { label: 'GPS Aktif', done: this.gpsStatus === 'success', active: !!this.selectedEmployeeId && this.gpsStatus !== 'success' },
                { label: 'Foto Wajah', done: !!this.capturedPhoto, active: this.gpsStatus === 'success' && !this.capturedPhoto },
                { label: 'Absen', done: false, active: this.canSubmit },
            ];
        },

        get canSubmit() {
            return this.selectedEmployeeId
                && this.latitude && this.longitude
                && this.capturedPhoto
                && this.shiftAllowed
                && this.gpsStatus === 'success';
        },

        init() {
            this.updateClock();
            setInterval(() => this.updateClock(), 1000);
            this.getLocation();
            this.checkShiftStatus();
            setInterval(() => this.checkShiftStatus(), 30000);
        },

        updateClock() {
            const now = new Date();
            this.currentTime = now.toLocaleTimeString('id-ID', { hour: '2-digit', minute: '2-digit', second: '2-digit' });
            this.currentDate = now.toLocaleDateString('id-ID', { weekday: 'long', year: 'numeric', month: 'long', day: 'numeric' });
        },

        async loadEmployee() {
            if (!this.selectedEmployeeId) {
                this.selectedDepartment = '';
                return;
            }
            try {
                const res = await fetch(`/api/employees/${this.selectedEmployeeId}`);
                const data = await res.json();
                this.selectedDepartment = data.department.name;
            } catch (e) {
                this.showErrorToast('Gagal memuat data pegawai.');
            }
        },

        getLocation() {
            this.gpsStatus = 'loading';
            this.gpsMessage = 'Mengambil lokasi GPS...';
            if (!navigator.geolocation) {
                this.gpsStatus = 'error';
                this.gpsMessage = 'Browser tidak mendukung Geolocation.';
                return;
            }
            navigator.geolocation.getCurrentPosition(
                (pos) => {
                    this.latitude = pos.coords.latitude;
                    this.longitude = pos.coords.longitude;
                    this.gpsStatus = 'success';
                    this.gpsMessage = `Lokasi terdeteksi (${this.latitude.toFixed(5)}, ${this.longitude.toFixed(5)})`;
                },
                (err) => {
                    this.gpsStatus = 'error';
                    const messages = {
                        1: 'Izin lokasi ditolak. Aktifkan GPS di browser.',
                        2: 'Lokasi tidak tersedia.',
                        3: 'Timeout saat mengambil lokasi.',
                    };
                    this.gpsMessage = messages[err.code] || 'Gagal mengambil lokasi GPS.';
                },
                { enableHighAccuracy: true, timeout: 15000, maximumAge: 0 }
            );
        },

        async checkShiftStatus() {
            try {
                const res = await fetch('/api/attendance/status');
                const data = await res.json();
                this.shiftStatus = true;
                this.shiftAllowed = data.allowed;
                this.shiftMessage = data.message;
                this.shiftInfo = data.shift;
            } catch (e) {
                this.shiftMessage = 'Gagal memeriksa status shift.';
            }
        },

        async startCamera() {
            try {
                this.cameraStream = await navigator.mediaDevices.getUserMedia({
                    video: { facingMode: 'user', width: { ideal: 640 }, height: { ideal: 480 } },
                    audio: false
                });
                this.$refs.video.srcObject = this.cameraStream;
                this.cameraActive = true;
            } catch (e) {
                this.showErrorToast('Tidak dapat mengakses kamera. Periksa izin browser.');
            }
        },

        capturePhoto() {
            const video = this.$refs.video;
            const canvas = this.$refs.canvas;
            canvas.width = video.videoWidth;
            canvas.height = video.videoHeight;
            const ctx = canvas.getContext('2d');
            ctx.translate(canvas.width, 0);
            ctx.scale(-1, 1);
            ctx.drawImage(video, 0, 0);
            this.capturedPhoto = canvas.toDataURL('image/jpeg', 0.85);
            this.stopCamera();
        },

        retakePhoto() {
            this.capturedPhoto = null;
            this.startCamera();
        },

        stopCamera() {
            if (this.cameraStream) {
                this.cameraStream.getTracks().forEach(t => t.stop());
                this.cameraStream = null;
            }
            this.cameraActive = false;
        },

        async submitAttendance() {
            if (!this.canSubmit || this.isSubmitting) return;
            this.isSubmitting = true;

            try {
                const res = await fetch('/api/attendance', {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').content,
                        'Accept': 'application/json',
                    },
                    body: JSON.stringify({
                        employee_id: this.selectedEmployeeId,
                        latitude: this.latitude,
                        longitude: this.longitude,
                        photo: this.capturedPhoto,
                    }),
                });

                const data = await res.json();

                if (data.success) {
                    this.successMessage = data.message;
                    this.successData = data.data;
                    this.showSuccess = true;
                } else {
                    this.showErrorToast(data.message);
                }
            } catch (e) {
                this.showErrorToast('Terjadi kesalahan jaringan. Coba lagi.');
            } finally {
                this.isSubmitting = false;
            }
        },

        resetForm() {
            this.showSuccess = false;
            this.selectedEmployeeId = '';
            this.selectedDepartment = '';
            this.capturedPhoto = null;
            this.successData = null;
            this.checkShiftStatus();
        },

        showErrorToast(msg) {
            this.errorMessage = msg;
            this.showError = true;
            setTimeout(() => this.showError = false, 6000);
        },
    };
}
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\tmot\Documents\Absensi Security Final\resources\views/attendance/index.blade.php ENDPATH**/ ?>