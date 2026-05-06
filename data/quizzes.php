<?php

$quizzes = [

[
    "id" => 1,
    "title" => "Fundamentos de JavaScript",
    "description" => "Teste seus conhecimentos básicos sobre JavaScript",
    "difficulty" => "easy",
    "xp" => 20,
    "questions" => [
        [
            "question" => "Qual é a forma correta de declarar uma variável em JavaScript?",
            "options" => ["variable x = 5;", "let x = 5;", "var x := 5;", "x = 5 let;"],
            "correct" => 1
        ],
        [
            "question" => "Qual método é usado para imprimir no console?",
            "options" => ["print()", "console.log()", "log()", "System.out.print()"],
            "correct" => 1
        ],
        [
            "question" => "O que é 'undefined' em JavaScript?",
            "options" => [
                "Um tipo de erro",
                "Uma variável declarada sem valor",
                "Uma função não definida",
                "Um objeto vazio"
            ],
            "correct" => 1
        ],
        [
            "question" => "Qual operador é usado para comparação estrita?",
            "options" => ["=", "==", "===", "!="],
            "correct" => 2
        ],
        [
            "question" => "Como criar uma função em JavaScript?",
            "options" => [
                "function myFunc() {}",
                "def myFunc() {}",
                "func myFunc() {}",
                "create function myFunc() {}"
            ],
            "correct" => 0
        ]
    ]
],

[
    "id" => 2,
    "title" => "React Básico",
    "description" => "Conceitos fundamentais do React",
    "difficulty" => "medium",
    "xp" => 20,
    "questions" => [
        [
            "question" => "O que é JSX?",
            "options" => [
                "Uma linguagem de programação",
                "Uma extensão de sintaxe para JavaScript",
                "Um framework CSS",
                "Um banco de dados"
            ],
            "correct" => 1
        ],
        [
            "question" => "Qual hook é usado para gerenciar estado?",
            "options" => ["useEffect", "useState", "useContext", "useReducer"],
            "correct" => 1
        ]
    ]
],

[
    "id" => 3,
    "title" => "HTML & CSS",
    "description" => "Conhecimentos sobre estrutura e estilização web",
    "difficulty" => "easy",
    "xp" => 20,
    "questions" => [
        [
            "question" => "Qual tag HTML é usada para criar um link?",
            "options" => ["<link>", "<a>", "<href>", "<url>"],
            "correct" => 1
        ],
        [
            "question" => "Como aplicar CSS inline a um elemento?",
            "options" => [
                'class="style"',
                'css="color: red"',
                'style="color: red"',
                'inline="color: red"'
            ],
            "correct" => 2
        ]
    ]
],

[
    "id" => 4,
    "title" => "TypeScript Essencial",
    "description" => "Tipos, interfaces e conceitos do TypeScript",
    "difficulty" => "medium",
    "xp" => 20,
    "questions" => [
        [
            "question" => "Como declarar um tipo em TypeScript?",
            "options" => [
                "type Name = string;",
                "var Name: type = string;",
                "declare Name as string;",
                "Name = string type;"
            ],
            "correct" => 0
        ],
        [
            "question" => "O que é uma interface?",
            "options" => [
                "Uma função",
                "Um contrato que define a estrutura de um objeto",
                "Uma classe abstrata",
                "Um tipo primitivo"
            ],
            "correct" => 1
        ]
    ]
],

[
    "id" => 5,
    "title" => "Git & Versionamento",
    "description" => "Controle de versão com Git",
    "difficulty" => "easy",
    "xp" => 20,
    "questions" => [
        [
            "question" => "Qual comando inicia um repositório Git?",
            "options" => ["git start", "git init", "git create", "git begin"],
            "correct" => 1
        ],
        [
            "question" => "Como adicionar arquivos ao staging?",
            "options" => ["git add", "git stage", "git push", "git commit"],
            "correct" => 0
        ]
    ]
]

];