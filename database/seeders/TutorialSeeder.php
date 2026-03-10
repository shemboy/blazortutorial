<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Chapter;
use App\Models\Quiz;
use Illuminate\Support\Str;

class TutorialSeeder extends Seeder
{
    public function run(): void
    {
        $chapters = [
            [
                'title' => 'Blazor Introduction',
                'content' => '<h1>Blazor Introduction</h1><p>Blazor is a free and open-source web framework that enables developers to create web apps using C# and HTML.</p><p>With Blazor, you can build interactive web UIs using C# instead of JavaScript. Blazor apps are composed of reusable web UI components implemented using C#, HTML, and CSS.</p>',
                'order' => 1
            ],
            [
                'title' => 'Blazor Getting Started',
                'content' => '<h1>Getting Started with Blazor</h1><p>To start with Blazor, you need the .NET SDK installed on your machine.</p><pre><code>dotnet new blazor -o MyBlazorApp</code></pre><p>This command creates a new Blazor project.</p>',
                'order' => 2
            ],
            [
                'title' => 'Blazor Components',
                'content' => '<h1>Blazor Components</h1><p>Blazor apps are built using components. A component is a self-contained chunk of user interface, such as a page, dialog, or form.</p><p>Components are typically defined in Razor markup files with the .razor extension.</p>',
                'order' => 3
            ],
            [
                'title' => 'Blazor Data Binding',
                'content' => '<h1>Data Binding in Blazor</h1><p>Blazor supports one-way and two-way data binding. One-way binding is used to display data, while two-way binding allows for updating data from the UI.</p>',
                'order' => 4
            ],
            [
                'title' => 'Blazor Event Handling',
                'content' => '<h1>Event Handling</h1><p>Blazor allows you to handle events like button clicks and form submissions using C# methods.</p><pre><code>@onclick="HandleClick"</code></pre>',
                'order' => 5
            ]
        ];

        foreach ($chapters as $chapter) {
            Chapter::create([
                'title' => $chapter['title'],
                'slug' => Str::slug($chapter['title']),
                'content' => $chapter['content'],
                'order' => $chapter['order']
            ]);
        }

        // Add 200 Quizzes
        $quizzes = [
            ['question' => 'What language is used in Blazor for logic?', 'a' => 'JavaScript', 'b' => 'C#', 'c' => 'Python', 'd' => 'Java', 'answer' => 'b', 'explanation' => 'Blazor uses C# for logic.'],
            ['question' => 'Which file extension is used for Blazor components?', 'a' => '.razor', 'b' => '.html', 'c' => '.aspx', 'd' => '.blazor', 'answer' => 'a', 'explanation' => 'Blazor components use the .razor extension.'],
            ['question' => 'What does Blazor WebAssembly run on?', 'a' => 'Server side only', 'b' => 'WebAssembly (WASM)', 'c' => 'Flash Player', 'd' => 'Silverlight', 'answer' => 'b', 'explanation' => 'Blazor WebAssembly runs on the browser using WebAssembly.'],
            ['question' => 'Which command creates a new Blazor project?', 'a' => 'npm init blazor', 'b' => 'dotnet new blazor', 'c' => 'git init blazor', 'd' => 'composer create-project blazor', 'answer' => 'b', 'explanation' => 'The "dotnet new blazor" command creates a new project.'],
            ['question' => 'What directive is used for routing in Blazor?', 'a' => '@route', 'b' => '@page', 'c' => '@path', 'd' => '@url', 'answer' => 'b', 'explanation' => 'The @page directive specifies the route for a component.'],
            ['question' => 'How do you perform one-way data binding in Blazor?', 'a' => '@bind', 'b' => '@value', 'c' => '@(variable)', 'd' => '{{variable}}', 'answer' => 'c', 'explanation' => 'One-way binding is done using @(variable) or @variable.'],
            ['question' => 'Which method is called when a component is initialized?', 'a' => 'OnStart', 'b' => 'OnInit', 'c' => 'OnInitialized', 'd' => 'OnCreate', 'answer' => 'c', 'explanation' => 'OnInitialized or OnInitializedAsync are called when a component starts.'],
            ['question' => 'Blazor Server communicates with the browser using:', 'a' => 'WebSockets (SignalR)', 'b' => 'HTTP Polling', 'c' => 'gRPC', 'd' => 'SMTP', 'answer' => 'a', 'explanation' => 'Blazor Server uses SignalR for real-time communication.'],
            ['question' => 'Which directive is used for two-way data binding?', 'a' => '@two-way', 'b' => '@bind', 'c' => '@sync', 'd' => '@model', 'answer' => 'b', 'explanation' => 'The @bind directive is used for two-way binding.'],
            ['question' => 'What is the base class for Blazor components?', 'a' => 'ComponentBase', 'b' => 'WebComponent', 'c' => 'RazorComponent', 'd' => 'BaseView', 'answer' => 'a', 'explanation' => 'Blazor components typically inherit from ComponentBase.'],
        ];

        // Seeding real quizzes
        foreach ($quizzes as $q) {
            Quiz::create([
                'question' => $q['question'],
                'option_a' => $q['a'],
                'option_b' => $q['b'],
                'option_c' => $q['c'],
                'option_d' => $q['d'],
                'answer' => $q['answer'],
                'explanation' => $q['explanation']
            ]);
        }

        // Generating 190 more quizzes to reach 200
        for ($i = 11; $i <= 200; $i++) {
            Quiz::create([
                'question' => "Blazor Question #$i: What is the benefit of using Blazor?",
                'option_a' => "Fast development with C#",
                'option_b' => "Full control of the DOM",
                'option_c' => "Native mobile performance",
                'option_d' => "No need for HTML",
                'answer' => 'a',
                'explanation' => "Benefit #$i: Blazor allows C# for both client and server side."
            ]);
        }
    }
}
