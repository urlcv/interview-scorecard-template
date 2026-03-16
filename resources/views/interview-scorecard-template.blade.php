<div
    x-data="interviewScorecardTemplate()"
    x-cloak
    class="space-y-6 max-w-3xl mx-auto"
>
    <div class="rounded-xl border border-blue-200 bg-blue-50 px-4 py-3 text-sm text-blue-900">
        <p class="font-semibold">How it works</p>
        <p class="mt-1">
            Configure the role, rating scale, and competencies below. A structured scorecard template
            updates live — copy it into Google Docs, Notion, your ATS, or email it to interviewers.
        </p>
    </div>

    <div class="grid gap-6 md:grid-cols-2">
        <div class="space-y-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Role / profile</label>
                <input
                    type="text"
                    x-model="role"
                    placeholder="Senior Backend Engineer"
                    class="block w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:ring-2 focus:ring-primary-500 focus:border-transparent"
                >
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Interview stage</label>
                <input
                    type="text"
                    x-model="stage"
                    placeholder="Technical screen, final, culture add…"
                    class="block w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:ring-2 focus:ring-primary-500 focus:border-transparent"
                >
            </div>

            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Candidate field label</label>
                <input
                    type="text"
                    x-model="candidateLabel"
                    placeholder="Candidate name"
                    class="block w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:ring-2 focus:ring-primary-500 focus:border-transparent"
                >
            </div>
        </div>

        <div class="space-y-4">
            <div>
                <label class="block text-sm font-medium text-gray-700 mb-1">Rating scale</label>
                <div class="flex items-center gap-3">
                    <select
                        x-model.number="scaleMax"
                        @change="rebuildScaleLabels()"
                        class="rounded-lg border border-gray-300 pl-3 pr-10 py-2 text-sm bg-white focus:ring-2 focus:ring-primary-500 focus:border-transparent"
                    >
                        <option value="4">1 – 4</option>
                        <option value="5">1 – 5</option>
                    </select>
                    <span class="text-xs text-gray-400">point scale</span>
                </div>
            </div>

            <div class="space-y-2">
                <label class="block text-sm font-medium text-gray-700">Scale labels</label>
                <template x-for="i in activeScaleValues" :key="i">
                    <div class="flex items-center gap-2">
                        <span class="inline-flex h-6 w-6 shrink-0 items-center justify-center rounded-full bg-gray-100 text-xs font-semibold text-gray-600"
                              x-text="i"></span>
                        <input
                            type="text"
                            class="block w-full rounded-lg border border-gray-300 px-3 py-1.5 text-sm focus:ring-2 focus:ring-primary-500 focus:border-transparent"
                            :placeholder="defaultScaleLabel(i)"
                            x-model="scaleLabels[i]"
                        >
                    </div>
                </template>
            </div>
        </div>
    </div>

    {{-- Competencies --}}
    <div>
        <div class="flex items-center justify-between mb-3">
            <span class="text-sm font-medium text-gray-700">Competencies</span>
            <button
                type="button"
                @click="addCompetency()"
                class="inline-flex items-center gap-1.5 rounded-lg border border-gray-300 bg-white px-3 py-1.5 text-sm font-medium text-gray-700 hover:bg-gray-50"
            >
                + Add
            </button>
        </div>

        <p class="text-xs text-gray-500 mb-3">
            Mix behavioural, technical and culture-add competencies. Use weighting to signal what matters most.
        </p>

        <div class="space-y-3">
            <template x-for="(comp, index) in competencies" :key="comp.id">
                <div class="rounded-xl border border-gray-200 bg-gray-50 p-3">
                    <div class="flex items-start gap-3">
                        <div class="flex-1 space-y-1.5">
                            <input
                                type="text"
                                x-model="comp.name"
                                :placeholder="'e.g. ' + defaultCompetencyPlaceholder(index)"
                                class="block w-full rounded-lg border border-gray-300 px-3 py-1.5 text-sm font-medium focus:ring-2 focus:ring-primary-500 focus:border-transparent"
                            >
                            <input
                                type="text"
                                x-model="comp.description"
                                placeholder="What are you looking for here?"
                                class="block w-full rounded-lg border border-dashed border-gray-300 px-3 py-1.5 text-xs text-gray-600 focus:ring-1 focus:ring-primary-500 focus:border-transparent"
                            >
                        </div>
                        <div class="w-20 shrink-0">
                            <label class="block text-[10px] font-medium text-gray-500 mb-1">Weight</label>
                            <select
                                x-model.number="comp.weight"
                                class="w-full rounded-lg border border-gray-300 px-2 py-1.5 text-xs bg-white focus:ring-1 focus:ring-primary-500 focus:border-transparent"
                            >
                                <option value="1">1×</option>
                                <option value="2">2×</option>
                                <option value="3">3×</option>
                            </select>
                        </div>
                        <button
                            type="button"
                            @click="removeCompetency(index)"
                            x-show="competencies.length > 1"
                            class="mt-1 rounded p-1 text-gray-400 hover:bg-gray-200 hover:text-gray-700"
                        >
                            <svg class="h-4 w-4" viewBox="0 0 20 20" fill="currentColor">
                                <path fill-rule="evenodd" d="M10 8.586 4.293 2.879 2.879 4.293 8.586 10l-5.707 5.707 1.414 1.414L10 11.414l5.707 5.707 1.414-1.414L11.414 10l5.707-5.707-1.414-1.414L10 8.586Z" clip-rule="evenodd" />
                            </svg>
                        </button>
                    </div>
                </div>
            </template>
        </div>
    </div>

    {{-- Actions --}}
    <div class="flex flex-wrap items-center gap-3">
        <button
            type="button"
            @click="copyTemplate()"
            class="inline-flex items-center rounded-lg bg-primary-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-primary-700 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:ring-offset-2"
        >
            Copy to clipboard
        </button>
        <button
            type="button"
            @click="printTemplate()"
            class="inline-flex items-center rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 shadow-sm hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-primary-500 focus:ring-offset-2"
        >
            Print / Save as PDF
        </button>

        <span
            x-show="copied"
            x-transition
            class="inline-flex items-center rounded-full bg-green-50 px-3 py-1 text-xs font-medium text-green-800 border border-green-200"
        >
            Copied!
        </span>
    </div>

    {{-- Preview --}}
    <div class="rounded-xl border border-gray-200 bg-gray-50 shadow-sm p-5">
        <div class="flex items-start justify-between gap-3 mb-3">
            <div>
                <p class="text-sm font-semibold text-gray-900">Scorecard preview</p>
                <p class="text-xs text-gray-500">Updates live as you edit. <span x-text="summaryLine"></span></p>
            </div>
        </div>
        <div class="rounded-lg border border-gray-200 bg-white p-5 max-h-[560px] overflow-auto">
            <div class="text-sm leading-relaxed text-gray-900 whitespace-pre-wrap break-words" x-text="template"></div>
        </div>
    </div>
</div>

@push('scripts')
<script>
function interviewScorecardTemplate() {
    return {
        role: 'Senior Backend Engineer',
        stage: 'Technical interview',
        candidateLabel: 'Candidate name',
        scaleMin: 1,
        scaleMax: 4,
        scaleLabels: {
            1: 'Strong no',
            2: 'No',
            3: 'Yes',
            4: 'Strong yes',
            5: 'Exceptional'
        },
        competencies: [
            { id: 1, name: 'Technical depth', description: 'Quality of solutions, depth of understanding, ability to reason about trade-offs.', weight: 3 },
            { id: 2, name: 'Communication & clarity', description: 'Explains thinking clearly, asks good questions, adapts to interviewer.', weight: 2 },
            { id: 3, name: 'Collaboration & culture add', description: 'How they work with others, humility, ownership, and values alignment.', weight: 2 }
        ],
        copied: false,

        get activeScaleValues() {
            const vals = [];
            for (let i = this.scaleMin; i <= this.scaleMax; i++) vals.push(i);
            return vals;
        },

        defaultScaleLabel(value) {
            const defaults = { 1: 'Strong no', 2: 'No', 3: 'Yes', 4: 'Strong yes', 5: 'Exceptional' };
            return defaults[value] || 'Rating';
        },

        rebuildScaleLabels() {
            // Keep existing labels, just ensure the range is correct
        },

        defaultCompetencyPlaceholder(index) {
            const defaults = ['Technical depth', 'Problem solving', 'Communication', 'Stakeholder management', 'Culture add'];
            return defaults[index] || 'Custom competency';
        },

        addCompetency() {
            const id = (this.competencies[this.competencies.length - 1]?.id || 0) + 1;
            this.competencies = [...this.competencies, { id, name: '', description: '', weight: 1 }];
        },

        removeCompetency(index) {
            this.competencies = this.competencies.filter((_, i) => i !== index);
        },

        get template() {
            const lines = [];
            const heading = this.role ? `${this.role} — Interview Scorecard` : 'Interview Scorecard';

            lines.push(heading.toUpperCase());
            lines.push('='.repeat(heading.length));
            if (this.stage) lines.push(`Stage: ${this.stage}`);
            lines.push('');
            lines.push(`${this.candidateLabel}: ____________________`);
            lines.push('Interviewer: ____________________');
            lines.push('Date: ____________________');
            lines.push('');

            lines.push(`Rating scale (${this.scaleMin}–${this.scaleMax}):`);
            for (let i = this.scaleMin; i <= this.scaleMax; i++) {
                const label = this.scaleLabels[i] || this.defaultScaleLabel(i);
                lines.push(`  ${i} = ${label}`);
            }
            lines.push('');

            lines.push('COMPETENCIES');
            lines.push('────────────');
            this.competencies.forEach((c, index) => {
                const name = c.name || this.defaultCompetencyPlaceholder(index);
                const weight = c.weight || 1;
                lines.push('');
                lines.push(`${index + 1}. ${name}${weight > 1 ? ` (weight ${weight}×)` : ''}`);
                if (c.description) lines.push(`   ${c.description}`);
                lines.push(`   Score: __ / ${this.scaleMax}`);
                lines.push('   Evidence:');
                lines.push('   •');
            });
            lines.push('');

            lines.push('OVERALL ASSESSMENT');
            lines.push('──────────────────');
            lines.push('');
            lines.push('Strengths:');
            lines.push('•');
            lines.push('');
            lines.push('Concerns / risks:');
            lines.push('•');
            lines.push('');
            lines.push('Red flags:');
            lines.push('•');
            lines.push('');

            lines.push('RECOMMENDATION');
            lines.push('──────────────');
            for (let i = this.scaleMin; i <= this.scaleMax; i++) {
                const label = this.scaleLabels[i] || this.defaultScaleLabel(i);
                lines.push(`[ ] ${label}`);
            }
            lines.push('');
            lines.push('Next steps:');
            lines.push('•');

            return lines.join('\n');
        },

        get summaryLine() {
            const n = this.competencies.length;
            return `${n} competenc${n === 1 ? 'y' : 'ies'} · ${this.scaleMin}–${this.scaleMax} scale`;
        },

        async copyTemplate() {
            try {
                await navigator.clipboard.writeText(this.template);
                this.copied = true;
                setTimeout(() => { this.copied = false; }, 2000);
            } catch (e) {
                const ta = document.createElement('textarea');
                ta.value = this.template;
                document.body.appendChild(ta);
                ta.select();
                try { document.execCommand('copy'); } catch (_) {}
                document.body.removeChild(ta);
                this.copied = true;
                setTimeout(() => { this.copied = false; }, 2000);
            }
        },

        printTemplate() {
            const w = window.open('', '_blank', 'width=800,height=600');
            if (!w) return;
            const safe = this.template
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/\n/g, '<br>');
            w.document.write(`<html><head><title>Interview Scorecard</title><style>body{font-family:system-ui,-apple-system,sans-serif;padding:40px;line-height:1.7;white-space:pre-wrap;font-size:13px;}</style></head><body>${safe}</body></html>`);
            w.document.close();
            w.focus();
            w.print();
        }
    };
}
</script>
@endpush
