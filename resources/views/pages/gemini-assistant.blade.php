@extends('layouts.app', ['title' => 'Gemini assistant | Migastl', 'heading' => 'Gemini assistant', 'subtitle' => 'Ask questions about your inventory workflow.'])
@section('content')
    <div class="two-col">
        <section class="panel span-8">
            <div class="panel-head">
                <div>
                    <h2>Ask Gemini</h2>
                    <p>Get a concise answer from your AI assistant.</p>
                </div><i data-lucide="sparkles" style="color:#4f46e5"></i>
            </div>
            <div class="panel-body">
                <form id="gemini-form"><label for="prompt">Your prompt</label><textarea id="prompt" required
                        placeholder="Summarize best practices for tracking issued laptops..."></textarea><button id="submit"
                        class="button" type="submit"><i data-lucide="send"></i> Send prompt</button></form>
                <div id="status" style="min-height:22px;margin-top:15px;color:#64748b"></div>
                <div id="response" class="empty" style="background:#f8fafc;text-align:left;min-height:130px">Your response
                    will appear here.</div>
            </div>
        </section>
        <section class="panel span-4">
            <div class="panel-head">
                <h2>Prompt ideas</h2>
            </div>
            <div class="panel-body">
                <p>Draft a monthly stock report.</p>
                <p>Explain how to audit asset movements.</p>
                <p>Create a laptop handover checklist.</p>
            </div>
        </section>
    </div>
    <script>document.getElementById('gemini-form').addEventListener('submit', async e => { e.preventDefault(); const button = document.getElementById('submit'), status = document.getElementById('status'), response = document.getElementById('response'); button.disabled = true; status.textContent = 'Generating response...'; try { const result = await fetch('{{ route('gemini.generate') }}', { method: 'POST', headers: { 'Content-Type': 'application/json', 'Accept': 'application/json' }, body: JSON.stringify({ prompt: document.getElementById('prompt').value }) }); const data = await result.json(); if (!result.ok) throw new Error(data.message || 'Request failed'); status.textContent = 'Response ready'; response.textContent = data.text } catch (error) { status.textContent = error.message } finally { button.disabled = false } });</script>
@endsection