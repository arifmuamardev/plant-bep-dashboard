<?php

namespace App\Http\Controllers;

use App\Models\Experiment;
use App\Services\LlmService;
use App\Services\ProtocolContextLoader;
use App\Services\TelemetryContextAssembler;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class CopilotController extends Controller
{
    /**
     * Handle the conversational AI Copilot chat sessions.
     */
    public function chat(
        Request $request,
        LlmService $llm,
        ProtocolContextLoader $protocolLoader,
        TelemetryContextAssembler $telemetryLoader
    ) {
        $request->validate([
            'message' => 'required|string|max:2000',
            'history' => 'nullable|array|max:10',
            'history.*.role' => 'required|in:user,model',
            'history.*.text' => 'required|string|max:3000',
            'experiment_id' => 'nullable|integer|exists:experiments,id',
            'plant_id' => 'nullable|integer|exists:plants,id',
        ]);

        $message = $request->input('message');
        $experimentId = $request->input('experiment_id');
        $plantId = $request->input('plant_id');

        // 1. Core System Instruction
        $systemInstruction = "You are the BEP Research Copilot, an experimental assistant for contextual research documentation. You assist operators, botanists, and electrophysiologists conducting bio-potential experiments on plants using the Graphtec GL900 logger.\n\n" .
            "Rules of engagement:\n" .
            "1. Answer in a professional, scientific, objective tone. Be clear and direct.\n" .
            "2. Respond using the exact localized language of the user's prompt (Indonesian, English, or Japanese).\n" .
            "3. Format your answers in beautiful GitHub-flavored markdown with clean tables, bullet points, and code boxes where useful.\n" .
            "4. Ground your responses strictly in the provided RESEARCH SOP CONTEXT and TELEMETRY CONTEXT when available. If the provided context is not sufficient, answer based on sound botanical and hardware operational principles.\n" .
            "5. Differentiate clearly between mechanical noise artifacts (table vibrations, hand movements) and true biological potential shifts (membrane polarization waves).";

        // 2. Aggregate RAG & Telemetry Context
        $contextString = "";

        // Keyword-based local SOP markdown scanning
        $contextString .= $protocolLoader->loadContextForQuery($message);

        // Active page telemetry context
        if ($experimentId) {
            $contextString .= $telemetryLoader->compileExperimentContext($experimentId);
        }

        // Active page plant timeline context
        if ($plantId) {
            $contextString .= $telemetryLoader->compilePlantContext($plantId);
        }

        // 3. Assemble Conversational Contents for Gemini API
        $contents = [];

        // Add history turns if present
        if ($request->has('history')) {
            foreach ($request->input('history') as $turn) {
                $contents[] = [
                    'role' => $turn['role'],
                    'parts' => [
                        ['text' => $turn['text']]
                    ]
                ];
            }
        }

        // Prepend contextual information to the latest user message or inject it
        $finalPrompt = "";
        if (!empty($contextString)) {
            $finalPrompt .= "Here is the active telemetry and research context to guide your response:\n" . $contextString . "\n";
        }
        $finalPrompt .= "User Query: " . $message;

        $contents[] = [
            'role' => 'user',
            'parts' => [
                ['text' => $finalPrompt]
            ]
        ];

        // 4. Generate Text response via Gemini Client
        $reply = $llm->generateText($contents, $systemInstruction);

        return response()->json([
            'message' => $reply,
        ]);
    }

    /**
     * Generate and dispatch a download for an automated AI Research Report.
     */
    public function downloadReport(
        Experiment $experiment,
        LlmService $llm,
        TelemetryContextAssembler $telemetryLoader
    ) {
        $contextString = $telemetryLoader->compileExperimentContext($experiment->id);

        $systemInstruction = "You are an academic research assistant formatting structured scientific experiment summary reports.";
        
        $prompt = "Write a comprehensive, publication-ready research report for the following experiment:\n\n" .
            "Experiment details:\n{$contextString}\n\n" .
            "Format the output strictly as Markdown containing:\n" .
            "1. # Scientific Research Summary: [Experiment Name]\n" .
            "2. ## Overview & Environment (Setup details, locations, coordinates)\n" .
            "3. ## Specimen Channels (Assigned plants, channels, initial health state)\n" .
            "4. ## Telemetry Analysis (Average temperature, light shifts, humidity aggregates)\n" .
            "5. ## Stimuli Reaction & Biosignals (Interpretation of average bioelectric CH voltage shifts aligned to stimulus times)\n" .
            "6. ## Conclusions & Replication Recommendations (Reproducibility index, notes for future runs)";

        $contents = [
            [
                'role' => 'user',
                'parts' => [
                    ['text' => $prompt]
                ]
            ]
        ];

        $reportMarkdown = $llm->generateText($contents, $systemInstruction);

        $filename = "Experiment_" . $experiment->id . "_AI_Report.md";

        return response($reportMarkdown, 200, [
            'Content-Type' => 'text/markdown',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]);
    }
}
