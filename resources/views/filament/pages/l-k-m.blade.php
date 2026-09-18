<x-filament-panels::page>

    <style>
        .lkm-page {
            width: 100%;
        }

        .lkm-header {
            margin-bottom: 24px;
        }

        .lkm-header h2 {
            font-size: 24px;
            font-weight: 700;
            margin: 0;
        }

        .lkm-header p {
            margin-top: 6px;
            font-size: 14px;
            color: #9ca3af;
        }

        .lkm-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 20px;
        }

        .lkm-card {
            border: 1px solid #2a2a2d;
            border-radius: 12px;
            padding: 22px;
            background: #18181b;
            transition: border-color 0.2s ease, transform 0.2s ease;
        }

        .lkm-card:hover {
            border-color: #00b894;
            transform: translateY(-2px);
        }

        .lkm-number {
            width: 40px;
            height: 40px;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            background: rgba(0, 184, 148, 0.12);
            color: #00b894;
            font-size: 16px;
            font-weight: 700;
            margin-bottom: 18px;
        }

        .lkm-title {
            font-size: 17px;
            font-weight: 600;
            color: #ffffff;
        }

        .lkm-description {
            margin-top: 7px;
            font-size: 13px;
            line-height: 1.6;
            color: #9ca3af;
        }

        .lkm-button {
            display: inline-flex;
            align-items: center;
            gap: 7px;
            margin-top: 20px;
            padding: 9px 14px;
            border-radius: 8px;
            background: #00a884;
            color: white;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
            transition: background 0.2s ease;
        }

        .lkm-button:hover {
            background: #009374;
        }

        @media (max-width: 1100px) {
            .lkm-grid {
                grid-template-columns: repeat(2, minmax(0, 1fr));
            }
        }

        @media (max-width: 700px) {
            .lkm-grid {
                grid-template-columns: 1fr;
            }
        }
    </style>

    <div class="lkm-page">

        <div class="lkm-header">
            <p>
                Daftar lembar kerja mahasiswa dalam pembelajaran PJBL-Ethnomedicine.
            </p>
        </div>

        <div class="lkm-grid">

            @for ($i = 1; $i <= 7; $i++)

                <div class="lkm-card">

                    <div class="lkm-number">
                        {{ $i }}
                    </div>

                    <div class="lkm-title">
                        LKM {{ $i }}
                    </div>

                    <div class="lkm-description">
                        Lembar Kerja Mahasiswa {{ $i }}
                    </div>

                    <a
                        href="{{ \App\Filament\Resources\Submissions\SubmissionResource::getUrl('index', ['lkm' => $i]) }}"
                        class="lkm-button"
                    >
                        <x-filament::icon
                            icon="heroicon-m-eye"
                            style="width: 16px; height: 16px;"
                        />

                        Lihat LKM
                    </a>

                </div>

            @endfor

        </div>

    </div>

</x-filament-panels::page>