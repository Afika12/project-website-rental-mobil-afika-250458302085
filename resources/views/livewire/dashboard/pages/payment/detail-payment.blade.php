<div class="w-full flex justify-center">
    <div class="w-full max-w-6xl mx-auto flex flex-col">
        <div class="w-full flex flex-col gap-5">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3">
                <flux:card class="p-3 bg-transparent flex flex-row items-center gap-3">
                    <div
                        class="p-2 rounded-md text-green-700 dark:text-green-400 bg-green-100 dark:bg-green-700/50 w-fit">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24">
                            <path fill="currentColor"
                                d="M10 20h4c3.771 0 5.657 0 6.828-1.172S22 15.771 22 12c0-.442-.002-1.608-.004-2H2c-.002.392 0 1.558 0 2c0 3.771 0 5.657 1.171 6.828S6.23 20 10 20"
                                opacity="0.5" />
                            <path fill="currentColor"
                                d="M9.995 4h4.01c3.781 0 5.672 0 6.846 1.116c.846.803 1.083 1.96 1.149 3.884v1H2V9c.066-1.925.303-3.08 1.149-3.884C4.323 4 6.214 4 9.995 4M12.5 15.25a.75.75 0 0 0 0 1.5H14a.75.75 0 0 0 0-1.5zm-6.5 0a.75.75 0 0 0 0 1.5h4a.75.75 0 0 0 0-1.5z" />
                        </svg>
                    </div>
                    <div class="flex flex-col">
                        <flux:heading class="opacity-70 text-sm">Bank: </flux:heading>
                        <h5 class="capitalize font-semibold">Mandiri </h5>
                    </div>
                </flux:card>
                <flux:card class="p-3 bg-transparent flex flex-row items-center gap-3">
                    <div
                        class="p-2 rounded-md text-yellow-700 dark:text-yellow-400 bg-yellow-100 dark:bg-yellow-700/50 w-fit">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24">
                            <path fill="currentColor"
                                d="M10 20h4c3.771 0 5.657 0 6.828-1.172S22 15.771 22 12c0-.442-.002-1.608-.004-2H2c-.002.392 0 1.558 0 2c0 3.771 0 5.657 1.171 6.828S6.23 20 10 20"
                                opacity="0.5" />
                            <path fill="currentColor"
                                d="M9.995 4h4.01c3.781 0 5.672 0 6.846 1.116c.846.803 1.083 1.96 1.149 3.884v1H2V9c.066-1.925.303-3.08 1.149-3.884C4.323 4 6.214 4 9.995 4M12.5 15.25a.75.75 0 0 0 0 1.5H14a.75.75 0 0 0 0-1.5zm-6.5 0a.75.75 0 0 0 0 1.5h4a.75.75 0 0 0 0-1.5z" />
                        </svg>
                    </div>
                    <div class="flex flex-col">
                        <flux:heading class="opacity-70 text-sm">Transfer ke: </flux:heading>
                        <h5 class="capitalize font-semibold">123 123 123 </h5>
                    </div>
                </flux:card>
                <flux:card class="p-3 bg-transparent flex flex-row items-center gap-3">
                    <div class="p-2 rounded-md text-red-700 dark:text-red-400 bg-red-100 dark:bg-red-700/50 w-fit">
                        <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24">
                            <path fill="currentColor"
                                d="M12 13c2.396 0 4.575.694 6.178 1.671c.8.49 1.484 1.065 1.978 1.69c.486.616.844 1.352.844 2.139c0 .845-.411 1.511-1.003 1.986c-.56.45-1.299.748-2.084.956c-1.578.417-3.684.558-5.913.558s-4.335-.14-5.913-.558c-.785-.208-1.524-.506-2.084-.956C3.41 20.01 3 19.345 3 18.5c0-.787.358-1.523.844-2.139c.494-.625 1.177-1.2 1.978-1.69C7.425 13.694 9.605 13 12 13"
                                class="duoicon-primary-layer" />
                            <path fill="currentColor"
                                d="M12 2c3.849 0 6.255 4.167 4.33 7.5A5 5 0 0 1 12 12c-3.849 0-6.255-4.167-4.33-7.5A5 5 0 0 1 12 2"
                                class="duoicon-secondary-layer" opacity="0.3" />
                        </svg>
                    </div>
                    <div class="flex flex-col">
                        <flux:heading class="opacity-70 text-sm">Atas Nama: </flux:heading>
                        <h5 class="capitalize font-semibold">123 123 123 </h5>
                    </div>
                </flux:card>
            </div>

            <flux:file-upload wire:model="attachments" multiple label="Bukti Transfer">
                <flux:file-upload.dropzone heading="Drop files here or click to browse"
                    text="JPG, PNG, GIF up to 2MB" />
            </flux:file-upload>

            @error('attachments')
                <flux:error>{{ $message }}</flux:error>
            @enderror


            <flux:button variant="primary">
                Selesaikan Pembayaran
            </flux:button>
        </div>

    </div>

</div>
