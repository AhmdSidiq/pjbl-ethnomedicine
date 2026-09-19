<x-filament-panels::page>

    <style>
        .answer-page {
            width: 100%;
        }

        .answer-header {
            margin-bottom: 24px;
        }

        .answer-header h2 {
            font-size: 24px;
            font-weight: 700;
            margin: 0;
        }

        .answer-header p {
            margin-top: 6px;
            font-size: 14px;
            color: #9ca3af;
        }

        .answer-list {
            display: flex;
            flex-direction: column;
            gap: 16px;
        }

        .answer-card {
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 20px;
            padding: 20px 22px;
            border: 1px solid #2a2a2d;
            border-radius: 12px;
            background: #18181b;
        }

        .answer-info {
            display: flex;
            align-items: center;
            gap: 16px;
            min-width: 0;
        }

        .answer-icon {
            width: 44px;
            height: 44px;
            flex-shrink: 0;
            display: flex;
            align-items: center;
            justify-content: center;
            border-radius: 10px;
            background: rgba(0, 184, 148, 0.12);
            color: #00b894;
        }

        .answer-title {
            font-size: 15px;
            font-weight: 600;
            color: #ffffff;
        }

        .answer-subtitle {
            margin-top: 4px;
            font-size: 13px;
            color: #9ca3af;
        }

        .answer-meta {
            display: flex;
            align-items: center;
            gap: 12px;
            flex-shrink: 0;
        }

        .answer-status {
            padding: 6px 10px;
            border-radius: 999px;
            background: rgba(0, 184, 148, 0.12);
            color: #00b894;
            font-size: 12px;
            font-weight: 600;
        }

        .answer-button {
            display: inline-flex;
            align-items: center;
            gap: 6px;
            padding: 8px 13px;
            border-radius: 8px;
            background: #00a884;
            color: white;
            font-size: 13px;
            font-weight: 600;
            text-decoration: none;
        }

        .answer-button:hover {
            background: #009374;
        }

        .answer-button.secondary {
            background: #27272a;
        }

        .answer-button.secondary:hover {
            background: #3f3f46;
        }

        @media (max-width: 900px) {
            .answer-card {
                align-items: flex-start;
                flex-direction: column;
            }

            .answer-meta {
                width: 100%;
                flex-wrap: wrap;
            }
        }
    </style>


    @php
        $creativeCount = \App\Models\EvaluationSubmission::where(
            'evaluation_type',
            'creative_thinking'
        )->count();

        $scienceCount = \App\Models\EvaluationSubmission::where(
            'evaluation_type',
            'scientific_literacy'
        )->count();
    @endphp


    <div class="answer-page">

        <div class="answer-header">

            <p>
                Kelola soal evaluasi dan lihat jawaban mahasiswa.
            </p>

        </div>


        <div class="answer-list">


            {{-- KETERAMPILAN BERPIKIR KREATIF --}}

            <div class="answer-card">

                <div class="answer-info">

                    <div class="answer-icon">
                        <x-filament::icon
                            icon="heroicon-m-light-bulb"
                            style="width: 21px; height: 21px;"
                        />
                    </div>

                    <div>

                        <div class="answer-title">
                            Keterampilan Berpikir Kreatif
                        </div>

                        <div class="answer-subtitle">
                            {{ $creativeCount }} mahasiswa telah mengumpulkan jawaban
                        </div>

                    </div>

                </div>


                <div class="answer-meta">

                    <span class="answer-status">
                        {{ $creativeCount }} Jawaban
                    </span>


                    <a
                        href="{{ asset('documents/evaluation/soal-keterampilan-berpikir-kreatif.pdf') }}"
                        target="_blank"
                        class="answer-button secondary"
                    >

                        <x-filament::icon
                            icon="heroicon-m-document-text"
                            style="width: 16px; height: 16px;"
                        />

                        Lihat Soal

                    </a>


                    <a
                        href="{{ \App\Filament\Resources\EvaluationSubmissions\EvaluationSubmissionResource::getUrl('index', ['type' => 'creative_thinking']) }}"
                        class="answer-button"
                    >

                        <x-filament::icon
                            icon="heroicon-m-eye"
                            style="width: 16px; height: 16px;"
                        />

                        Lihat Jawaban

                    </a>

                </div>

            </div>



            {{-- KEMAMPUAN LITERASI SAINS --}}

            <div class="answer-card">

                <div class="answer-info">

                    <div class="answer-icon">
                        <x-filament::icon
                            icon="heroicon-m-academic-cap"
                            style="width: 21px; height: 21px;"
                        />
                    </div>

                    <div>

                        <div class="answer-title">
                            Kemampuan Literasi Sains
                        </div>

                        <div class="answer-subtitle">
                            {{ $scienceCount }} mahasiswa telah mengumpulkan jawaban
                        </div>

                    </div>

                </div>


                <div class="answer-meta">

                    <span class="answer-status">
                        {{ $scienceCount }} Jawaban
                    </span>


                    <a
                        href="{{ asset('documents/evaluation/soal-kemampuan-literasi-sains.pdf') }}"
                        target="_blank"
                        class="answer-button secondary"
                    >

                        <x-filament::icon
                            icon="heroicon-m-document-text"
                            style="width: 16px; height: 16px;"
                        />

                        Lihat Soal

                    </a>


                    <a
                        href="{{ \App\Filament\Resources\EvaluationSubmissions\EvaluationSubmissionResource::getUrl('index', ['type' => 'scientific_literacy']) }}"
                        class="answer-button"
                    >

                        <x-filament::icon
                            icon="heroicon-m-eye"
                            style="width: 16px; height: 16px;"
                        />

                        Lihat Jawaban

                    </a>

                </div>

            </div>

        </div>

    </div>

</x-filament-panels::page>