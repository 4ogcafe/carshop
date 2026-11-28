<div
    x-data="{
        open: false,
        stream: null,
        error: null,
        saved: 0,
        facing: 'environment',
        async start() {
            this.error = null
            this.stopTracks()
            this.open = true

            if (!navigator.mediaDevices?.getUserMedia) {
                this.error = 'このブラウザではカメラを起動できません。'
                return
            }

            try {
                this.stream = await navigator.mediaDevices.getUserMedia({
                    audio: false,
                    video: {
                        facingMode: { ideal: this.facing },
                        width: { ideal: 1600 },
                        height: { ideal: 1200 },
                    },
                })
                await this.$nextTick()
                this.$refs.video.srcObject = this.stream
                await this.$refs.video.play()
            } catch (e) {
                this.error = 'カメラを起動できませんでした。ブラウザのカメラ許可を確認してください。'
            }
        },
        stopTracks() {
            this.stream?.getTracks().forEach((track) => track.stop())
            this.stream = null
        },
        close() {
            this.stopTracks()
            this.open = false
            this.error = null
            this.saved = 0
        },
        async flip() {
            this.facing = this.facing === 'environment' ? 'user' : 'environment'
            await this.start()
        },
        async shoot() {
            const video = this.$refs.video
            const canvas = this.$refs.canvas

            if (!video?.videoWidth) {
                this.error = '映像を取得できませんでした。もう一度お試しください。'
                return
            }

            const scale = Math.min(1, 1600 / video.videoWidth, 1200 / video.videoHeight)
            canvas.width = Math.round(video.videoWidth * scale)
            canvas.height = Math.round(video.videoHeight * scale)
            const context = canvas.getContext('2d', { alpha: false })
            context.drawImage(video, 0, 0, canvas.width, canvas.height)

            const blob = await new Promise((resolve) => canvas.toBlob(resolve, 'image/jpeg', 0.82))
            if (!blob) {
                this.error = '写真を保存できませんでした。もう一度撮影してください。'
                return
            }

            const file = new File([blob], `camera-${Date.now()}.jpg`, { type: 'image/jpeg' })
            const root = document.querySelector('[data-camera-target=\'car-photos\'] .filepond--root')
            const pond = window.FilePond?.find(root)

            if (!pond) {
                this.error = '写真欄の準備ができていません。少し待ってからもう一度撮影してください。'
                return
            }

            this.error = null
            pond.addFile(file).then(() => {
                this.saved += 1
            }).catch(() => {
                this.error = '写真を追加できませんでした。枚数の上限を確認してください。'
            })
        },
    }"
    class="mb-2"
>
    <x-filament::button
        type="button"
        color="gray"
        icon="heroicon-o-camera"
        x-on:click="start()"
    >
        カメラで撮影
    </x-filament::button>

    <div
        x-cloak
        x-show="open"
        class="fixed inset-0 z-50 flex items-center justify-center bg-gray-950/80 p-4"
        x-on:keydown.escape.window="close()"
    >
        <div class="w-full max-w-3xl overflow-hidden rounded-xl bg-white shadow-xl dark:bg-gray-900">
            <div class="flex items-center justify-between border-b border-gray-200 px-4 py-3 dark:border-white/10">
                <p class="text-sm font-semibold text-gray-950 dark:text-white">カメラで撮影</p>
                <button type="button" class="text-sm text-gray-500" x-on:click="close()">閉じる</button>
            </div>

            <div class="bg-black">
                <video
                    x-ref="video"
                    class="max-h-[60vh] w-full object-contain"
                    autoplay
                    playsinline
                    muted
                ></video>
                <canvas x-ref="canvas" class="hidden"></canvas>
            </div>

            <p x-show="saved" x-text="`${saved}枚を追加しました。アップロードは撮影の裏で続きます。`" class="px-4 pt-3 text-sm text-gray-600 dark:text-gray-300"></p>
            <p x-show="error" x-text="error" class="px-4 pt-3 text-sm text-danger-600"></p>

            <div class="flex items-center justify-end gap-2 px-4 py-3">
                <x-filament::button type="button" color="gray" x-on:click="flip()" x-show="stream">
                    カメラを切替
                </x-filament::button>
                <x-filament::button type="button" icon="heroicon-o-camera" x-on:click="shoot()" x-bind:disabled="!stream">
                    撮影する
                </x-filament::button>
            </div>
        </div>
    </div>
</div>
