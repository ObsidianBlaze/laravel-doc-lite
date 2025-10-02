<!DOCTYPE html>
<html lang="en" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>API Documentation</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        pre code {
            display: block;
            padding: 1rem;
            word-wrap: break-word;
            white-space: pre-wrap;
            background-color: #1f2937;
            color: #d1d5db;
            border-radius: 0.5rem;
        }
        .string { color: #a5f3fc; }
        .number { color: #f9a8d4; }
        .boolean { color: #d8b4fe; }
        .null { color: #fca5a5; }
        .key { color: #6ee7b7; }
    </style>
</head>
<body class="bg-gray-100 font-sans antialiased">
<div class="flex min-h-screen">
    <!-- Sidebar -->
    <aside class="w-1/4 bg-white border-r border-gray-200 p-8 fixed h-full overflow-y-auto">
        <h1 class="text-2xl font-bold text-gray-800 mb-6">API Endpoints</h1>
        <nav>
            <ul>
                @foreach($endpoints as $uri => $methods)
                    <li class="mb-4">
                        <h2 class="text-lg font-semibold text-gray-600 truncate">{{ $uri }}</h2>
                        <ul class="ml-4 mt-2 border-l border-gray-200">
                            @foreach($methods as $endpoint)
                                @php
                                    $method = strtolower($endpoint['method']);
                                    $methodColors = [
                                        'get' => 'text-sky-600',
                                        'post' => 'text-green-600',
                                        'put' => 'text-yellow-600',
                                        'patch' => 'text-orange-600',
                                        'delete' => 'text-red-600',
                                    ];
                                @endphp
                                <li class="py-1">
                                    <a href="#{{ Str::slug($endpoint['method'].'-'.$endpoint['uri']) }}" class="flex items-center space-x-2 text-gray-500 hover:text-gray-900 transition-colors">
                                        <span class="font-mono uppercase font-bold w-14 text-sm {{ $methodColors[$method] ?? 'text-gray-600' }}">{{ $endpoint['method'] }}</span>
                                        <span class="text-sm truncate">{{ $endpoint['uri'] }}</span>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </li>
                @endforeach
            </ul>
        </nav>
    </aside>

    <!-- Main Content -->
    <main class="w-3/4 ml-auto p-12">
        @foreach($endpoints as $uri => $methods)
            @foreach($methods as $endpoint)
                <div id="{{ Str::slug($endpoint['method'].'-'.$endpoint['uri']) }}" class="bg-white p-8 rounded-lg shadow-md mb-12" x-data="{ activeTab: 'response' }">
                    <div class="flex items-center justify-between mb-4">
                        @php
                            $method = strtolower($endpoint['method']);
                            $methodPillColors = [
                                'get' => 'bg-sky-100 text-sky-800',
                                'post' => 'bg-green-100 text-green-800',
                                'put' => 'bg-yellow-100 text-yellow-800',
                                'patch' => 'bg-orange-100 text-orange-800',
                                'delete' => 'bg-red-100 text-red-800',
                            ];
                        @endphp
                        <span class="px-3 py-1 text-sm font-bold rounded-full {{ $methodPillColors[$method] ?? 'bg-gray-100 text-gray-800' }}">{{ $endpoint['method'] }}</span>
                        <span class="font-mono text-lg text-gray-700 break-all">{{ $endpoint['uri'] }}</span>
                    </div>
                    <p class="text-gray-600 mb-6 border-t pt-4">{{ $endpoint['test_name'] }}</p>

                    <!-- Tabs -->
                    <div class="mb-6 border-b border-gray-200">
                        <nav class="flex space-x-4" aria-label="Tabs">
                            <button @click="activeTab = 'response'" :class="activeTab === 'response' ? 'border-indigo-500 text-indigo-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'" class="whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
                                Response
                            </button>
                            <button @click="activeTab = 'request'" :class="activeTab === 'request' ? 'border-indigo-500 text-indigo-600' : 'border-transparent text-gray-500 hover:text-gray-700 hover:border-gray-300'" class="whitespace-nowrap py-4 px-1 border-b-2 font-medium text-sm">
                                Request
                            </button>
                        </nav>
                    </div>

                    <!-- Response Panel -->
                    <div x-show="activeTab === 'response'">
                        <h3 class="text-xl font-semibold mb-2 text-gray-800">Response</h3>
                        <p class="mb-4">
                            <span class="font-bold">Status:</span>
                            <span class="{{ $endpoint['response']['status'] >= 400 ? 'text-red-500' : 'text-green-500' }}">{{ $endpoint['response']['status'] }}</span>
                        </p>

                        @if(!empty($endpoint['response']['body']) && is_array($endpoint['response']['body']))
                            <h4 class="font-semibold mb-2 text-gray-700">Body</h4>
                            <pre><code id="response-{{ Str::slug($endpoint['method'].'-'.$endpoint['uri']) }}"></code></pre>
                            <script>
                                document.addEventListener('DOMContentLoaded', function() {
                                    const responseData = @json($endpoint['response']['body'] ?? []);
                                    const responseElement = document.getElementById('response-{{ Str::slug($endpoint['method'].'-'.$endpoint['uri']) }}');
                                    if (responseElement && responseData) {
                                        responseElement.innerHTML = syntaxHighlight(JSON.stringify(responseData, undefined, 4));
                                    }
                                });
                            </script>
                        @else
                            <p class="text-gray-500 italic">No response body or body is not JSON.</p>
                        @endif

                        @if(!empty(array_filter($endpoint['response']['headers'])))
                            <h4 class="font-semibold mt-6 mb-2 text-gray-700">Headers</h4>
                            <div class="bg-gray-800 text-gray-300 rounded-lg p-4 text-sm font-mono overflow-x-auto">
                                @foreach($endpoint['response']['headers'] as $key => $values)
                                    <p><span class="text-emerald-300">{{ $key }}:</span> {{ implode(', ', $values) }}</p>
                                @endforeach
                            </div>
                        @endif
                    </div>

                    <!-- Request Panel -->
                    <div x-show="activeTab === 'request'" style="display: none;">
                        <h3 class="text-xl font-semibold mb-2 text-gray-800">Request</h3>

                        @if(!empty($endpoint['request']['body']) && is_array($endpoint['request']['body']) && count($endpoint['request']['body']) > 0)
                            <h4 class="font-semibold mb-2 text-gray-700">Body</h4>
                            <pre><code id="request-{{ Str::slug($endpoint['method'].'-'.$endpoint['uri']) }}"></code></pre>
                            <script>
                                document.addEventListener('DOMContentLoaded', function() {
                                    const requestData = @json($endpoint['request']['body'] ?? []);
                                    const requestElement = document.getElementById('request-{{ Str::slug($endpoint['method'].'-'.$endpoint['uri']) }}');
                                    if (requestElement && requestData && Object.keys(requestData).length > 0) {
                                        requestElement.innerHTML = syntaxHighlight(JSON.stringify(requestData, undefined, 4));
                                    }
                                });
                            </script>
                        @else
                            <p class="text-gray-500 italic">
                                @if($endpoint['method'] === 'GET')
                                    GET requests typically don't have request bodies
                                @else
                                    No request body.
                                @endif
                            </p>
                        @endif

                        @if(!empty($endpoint['request']['query']) && is_array($endpoint['request']['query']) && count($endpoint['request']['query']) > 0)
                            <h4 class="font-semibold mt-6 mb-2 text-gray-700">Query Parameters</h4>
                            <div class="bg-gray-800 text-gray-300 rounded-lg p-4 text-sm font-mono overflow-x-auto">
                                @foreach($endpoint['request']['query'] as $key => $value)
                                    <p><span class="text-emerald-300">{{ $key }}:</span> {{ is_array($value) ? implode(', ', $value) : $value }}</p>
                                @endforeach
                            </div>
                        @endif

                        @if(!empty(array_filter($endpoint['request']['headers'])))
                            <h4 class="font-semibold mt-6 mb-2 text-gray-700">Headers</h4>
                            <div class="bg-gray-800 text-gray-300 rounded-lg p-4 text-sm font-mono overflow-x-auto">
                                @foreach($endpoint['request']['headers'] as $key => $values)
                                    <p><span class="text-emerald-300">{{ $key }}:</span> {{ implode(', ', $values) }}</p>
                                @endforeach
                            </div>
                        @endif
                    </div>
                </div>
            @endforeach
        @endforeach
    </main>
</div>

<script>
    function syntaxHighlight(json) {
        if (typeof json !== 'string') {
            json = JSON.stringify(json, undefined, 4);
        }
        json = json.replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;');
        return json.replace(/("(\\u[a-zA-Z0-9]{4}|\\[^u]|[^\\"])*"(\s*:)?|\b(true|false|null)\b|-?\d+(?:\.\d*)?(?:[eE][+\-]?\d+)?)/g, function (match) {
            let cls = 'number';
            if (/^"/.test(match)) {
                if (/:$/.test(match)) {
                    cls = 'key';
                } else {
                    cls = 'string';
                }
            } else if (/true|false/.test(match)) {
                cls = 'boolean';
            } else if (/null/.test(match)) {
                cls = 'null';
            }
            return '<span class="' + cls + '">' + match + '</span>';
        });
    }

    // Initialize all code blocks when page loads
    document.addEventListener('DOMContentLoaded', function() {
        console.log('DocLite documentation loaded successfully!');
    });
</script>
</body>
</html>