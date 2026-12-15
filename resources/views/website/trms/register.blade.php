@extends('website.layouts.trms')

@section('title', __('trms.form.title'))

@section('content')
@if (session('registration_success'))
<div class="trms-container mb-6">
    <div class="trms-card" style="border: 2px solid var(--trms-green); background: var(--trms-green-soft);">
        <h2 style="color: var(--trms-green); margin: 0 0 .5rem;">✓ Registration submitted</h2>
        <p style="margin: 0 0 .5rem;">Your tracking ID:</p>
        <p style="font-size: 2rem; font-weight: 800; letter-spacing: .08em; color: var(--trms-green); font-family: monospace; margin: .25rem 0 1rem;">
            {{ session('registration_success') }}
        </p>
        <p style="margin: 0 0 1rem; color: var(--trms-muted);">
            <strong>Save this ID.</strong> You will need it — along with the email you used — to track your title.
        </p>
        <a href="{{ route('trms.status') }}" class="trms-btn trms-btn--primary">Go to tracking →</a>
    </div>
</div>
@endif
<div class="trms-container max-w-5xl"
     x-data="{
        step: 1,
        next() {
            const fs = this.$refs['step' + this.step];
            if (!fs) { this.step++; return; }
            const fields = fs.querySelectorAll('input, select, textarea');
            for (const f of fields) {
                if (!f.checkValidity()) { f.reportValidity(); return; }
            }
            this.step++;
        },
        prev() { if (this.step > 1) this.step--; },
        validateAll(e) {
            for (let i = 1; i <= 5; i++) {
                const fs = this.$refs['step' + i];
                if (!fs) continue;
                const fields = fs.querySelectorAll('input, select, textarea');
                for (const f of fields) {
                    if (!f.checkValidity()) {
                        e.preventDefault();
                        this.step = i;
                        f.reportValidity();
                        return;
                    }
                }
            }
        }
     }">

    <header class="trms-page-head">
        <span class="trms-eyebrow">{{ __('trms.form.eyebrow') }}</span>
        <h1 class="trms-h1">{{ __('trms.form.title') }}</h1>
        <p class="trms-lead">{{ __('trms.form.lead') }}</p>
    </header>

    <div class="trms-stepper">
        @foreach ([1 => 'step_1', 2 => 'step_2', 3 => 'step_3', 4 => 'step_4', 5 => 'step_5'] as $i => $label)
            <button type="button" class="trms-stepper__item"
                    :class="{ 'is-active': step === {{ $i }}, 'is-done': step > {{ $i }} }"
                    @click="step = {{ $i }}">
                <span class="trms-stepper__num">{{ $i }}</span>
                <span>{{ __('trms.form.'.$label) }}</span>
            </button>
        @endforeach
    </div>

    <form method="POST" action="{{ route('trms.register.store') }}"
          class="trms-card" novalidate
          @submit="validateAll($event)">
        @csrf

        {{-- 1. Researcher --}}
        <fieldset class="trms-fieldset" x-ref="step1" x-show="step === 1">
            <legend class="trms-legend">
                <span class="trms-legend__step">1</span>{{ __('trms.form.researcher_info') }}
            </legend>
            <div class="trms-grid trms-grid--2">
                <x-field :label="__('trms.form.full_name')" name="full_name" required>
                    <input id="full_name" name="full_name" class="trms-input" required maxlength="150">
                </x-field>
                <x-field :label="__('trms.form.academic_rank')" name="academic_rank" required>
                    <select id="academic_rank" name="academic_rank" class="trms-select" required>
                        <option value="">—</option>
                        @foreach (config('trms.options.ranks') as $code)
                            <option value="{{ $code }}">{{ $code }} — {{ __('trms.opt.ranks.'.$code) }}</option>
                        @endforeach
                    </select>
                </x-field>
                <x-field :label="__('trms.form.qualification')" name="qualification" required>
                    <select id="qualification" name="qualification" class="trms-select" required>
                        <option value="">—</option>
                        @foreach (config('trms.options.qualifications') as $code)
                            <option value="{{ $code }}">{{ $code }} — {{ __('trms.opt.qualifications.'.$code) }}</option>
                        @endforeach
                    </select>
                </x-field>
                <x-field :label="__('trms.form.email')" name="email" required>
                    <input id="email" name="email" type="email" dir="ltr" class="trms-input" required maxlength="150">
                </x-field>
                <x-field :label="__('trms.form.mobile')" name="mobile" required>
                    <input id="mobile" name="mobile" type="tel" dir="ltr" class="trms-input" required maxlength="40">
                </x-field>

                {{-- Country --}}
                <x-field :label="__('trms.form.country')" name="country" required>
                    <select id="country" name="country" class="trms-select" required>
                        <option value="">— {{ __('trms.select_country') }} —</option>
                        @foreach (config('countries.list') as $code => $name)
                            <option value="{{ $code }}">{{ $name }}</option>
                        @endforeach
                    </select>
                </x-field>

                <x-field :label="__('trms.form.province')" name="province" required>
                    <select id="province" name="province" class="trms-select" required>
                        <option value="">—</option>
                        @foreach (config('trms.options.provinces') as $code)
                            <option value="{{ $code }}">{{ __('trms.opt.provinces.'.$code) }}</option>
                        @endforeach
                    </select>
                </x-field>
                <x-field :label="__('trms.form.region')" name="region">
                    <input id="region" name="region" class="trms-input" maxlength="100">
                </x-field>
                <x-field :label="__('trms.form.designation')" name="designation">
                    <input id="designation" name="designation" class="trms-input" maxlength="100">
                </x-field>
                <x-field :label="__('trms.form.department')" name="department" required>
                    <input id="department" name="department" class="trms-input" required maxlength="100">
                </x-field>
            </div>
        </fieldset>

        {{-- 2. Institution --}}
        <fieldset class="trms-fieldset" x-ref="step2" x-show="step === 2" x-cloak>
            <legend class="trms-legend">
                <span class="trms-legend__step">2</span>{{ __('trms.form.institution_info') }}
            </legend>
            <div class="trms-grid trms-grid--2">
                <x-field :label="__('trms.form.institution_category')" name="institution_category" required>
                    <select id="institution_category" name="institution_category" class="trms-select" required>
                        <option value="">—</option>
                        @foreach (config('trms.options.institution_categories') as $code)
                            <option value="{{ $code }}">{{ $code }} — {{ __('trms.opt.institution_categories.'.$code) }}</option>
                        @endforeach
                    </select>
                </x-field>
                <x-field :label="__('trms.form.institution_name')" name="institution_name" required>
                    <input id="institution_name" name="institution_name" class="trms-input" required maxlength="200">
                </x-field>
                <x-field :label="__('trms.form.institution_ownership')" name="institution_ownership" required>
                    <select id="institution_ownership" name="institution_ownership" class="trms-select" required>
                        <option value="">—</option>
                        @foreach (config('trms.options.ownership') as $code)
                            <option value="{{ $code }}">{{ __('trms.opt.ownership.'.$code) }}</option>
                        @endforeach
                    </select>
                </x-field>
                <x-field :label="__('trms.form.institution_country')" name="institution_country" required>
                    <select id="institution_country" name="institution_country" class="trms-select" required>
                        <option value="">— {{ __('trms.select_country') }} —</option>
                        @foreach (config('countries.list') as $code => $name)
                            <option value="{{ $code }}">{{ $name }}</option>
                        @endforeach
                    </select>
                </x-field>
                <x-field :label="__('trms.form.institution_province')" name="institution_province">
                    <select id="institution_province" name="institution_province" class="trms-select">
                        <option value="">—</option>
                        @foreach (config('trms.options.provinces') as $code)
                            <option value="{{ $code }}">{{ __('trms.opt.provinces.'.$code) }}</option>
                        @endforeach
                    </select>
                </x-field>
                <x-field :label="__('trms.form.faculty')" name="faculty">
                    <input id="faculty" name="faculty" class="trms-input" maxlength="150">
                </x-field>
            </div>
        </fieldset>

        {{-- 3. Research --}}
        <fieldset class="trms-fieldset" x-ref="step3" x-show="step === 3" x-cloak>
            <legend class="trms-legend">
                <span class="trms-legend__step">3</span>{{ __('trms.form.research_info') }}
            </legend>
            <div class="trms-grid">
                <x-field :label="__('trms.form.title_field')" name="title" required>
                    <input id="title" name="title" class="trms-input" required maxlength="300">
                </x-field>
                <div class="trms-grid trms-grid--3">
                    <x-field :label="__('trms.form.title_language')" name="title_language" required>
                        <select id="title_language" name="title_language" class="trms-select" required>
                            @foreach (config('trms.options.title_languages') as $code)
                                <option value="{{ $code }}">{{ __('trms.opt.title_languages.'.$code) }}</option>
                            @endforeach
                        </select>
                    </x-field>
                    <x-field :label="__('trms.form.theme')" name="theme" required>
                        <select id="theme" name="theme" class="trms-select" required>
                            <option value="">—</option>
                            @foreach (config('trms.options.themes') as $code)
                                <option value="{{ $code }}">{{ $code }} — {{ __('trms.opt.themes.'.$code) }}</option>
                            @endforeach
                        </select>
                    </x-field>
                    <x-field :label="__('trms.form.subtheme')" name="subtheme" required>
                        <select id="subtheme" name="subtheme" class="trms-select" required>
                            <option value="">—</option>
                            @foreach (config('trms.options.subthemes') as $code)
                                <option value="{{ $code }}">{{ $code }} — {{ __('trms.opt.subthemes.'.$code) }}</option>
                            @endforeach
                        </select>
                    </x-field>
                </div>
                <div class="trms-grid trms-grid--2">
                    <x-field :label="__('trms.form.category')" name="category" required>
                        <select id="category" name="category" class="trms-select" required>
                            @foreach (config('trms.options.categories') as $code)
                                <option value="{{ $code }}">{{ __('trms.opt.categories.'.$code) }}</option>
                            @endforeach
                        </select>
                    </x-field>
                    <x-field :label="__('trms.form.authors')" name="authors" required>
                        <input id="authors" name="authors" type="number" min="1" max="20" value="1" class="trms-input" required>
                    </x-field>
                    <x-field :label="__('trms.form.coauthors')" name="coauthor_names">
                        <input id="coauthor_names" name="coauthor_names" class="trms-input" maxlength="500">
                    </x-field>
                    <x-field :label="__('trms.form.coauthor_institutions')" name="coauthor_institutions">
                        <input id="coauthor_institutions" name="coauthor_institutions" class="trms-input" maxlength="500">
                    </x-field>
                </div>
                <x-field :label="__('trms.form.keywords')" name="keywords" :hint="__('trms.form.keywords_hint')" required>
                    <input id="keywords" name="keywords" class="trms-input" required maxlength="300">
                </x-field>
                {{-- <x-field :label="__('trms.form.rationale')" name="rationale" required>
                    <textarea id="rationale" name="rationale" class="trms-textarea" required maxlength="2000"></textarea>
                </x-field> --}}
            </div>
        </fieldset>

        {{-- 4. Maqasid --}}
        <fieldset class="trms-fieldset" x-ref="step4" x-show="step === 4" x-cloak>
            <legend class="trms-legend">
                <span class="trms-legend__step">4</span>{{ __('trms.form.maqasid_info') }}
            </legend>
            <p class="trms-card__hint mb-4">{{ __('trms.form.maqasid_hint') }}</p>
            <div class="trms-grid trms-grid--2">
                @foreach (config('trms.options.maqasid') as $code)
                    <label class="trms-check">
                        <input type="checkbox" name="maqasid[]" value="{{ $code }}">
                        <span>{{ __('trms.opt.maqasid.'.$code) }}</span>
                    </label>
                @endforeach
            </div>
        </fieldset>

        {{-- 5. Declaration --}}
        <fieldset class="trms-fieldset" x-ref="step5" x-show="step === 5" x-cloak>
            <legend class="trms-legend">
                <span class="trms-legend__step">5</span>{{ __('trms.form.declaration_info') }}
            </legend>
            <div class="grid gap-3">
                @foreach (['decl_accurate', 'decl_title', 'decl_acceptance', 'decl_revision', 'decl_consent'] as $decl)
                    <label class="trms-check">
                        <input type="checkbox" name="declarations[]" value="{{ $decl }}" required>
                        <span>{{ __('trms.form.'.$decl) }}</span>
                    </label>
                @endforeach
            </div>
        </fieldset>

        <div class="flex flex-wrap items-center justify-between gap-3 mt-8 pt-6 border-t border-[color:var(--trms-line)]">
            <button type="button" class="trms-btn trms-btn--ghost" x-show="step > 1" @click="prev()" x-cloak>
                {{ __('trms.form.prev') }}
            </button>
            <span class="flex-1"></span>
            <button type="button" class="trms-btn trms-btn--primary" x-show="step < 5" @click="next()">
                {{ __('trms.form.next') }}
            </button>
            <button type="submit" class="trms-btn trms-btn--gold" x-show="step === 5" x-cloak>
                {{ __('trms.form.submit') }}
            </button>
        </div>
    </form>
</div>
@endsection