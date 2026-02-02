<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Темы PHP курса</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        
        body {
            font-family: Arial, sans-serif;
            background: white;
            display: flex;
        }
        
        .sidebar {
            width: 250px;
            height: 100vh;
            background: #2c3e50;
            color: white;
            padding: 20px;
            overflow-y: auto;
        }
        
        .topics-title {
            font-size: 1rem;
            color: #95a5a6;
            margin-bottom: 15px;
            text-transform: uppercase;
            letter-spacing: 1px;
        }
        
        .topic-item {
            display: block;
            padding: 12px 15px;
            margin-bottom: 5px;
            background: rgba(255,255,255,0.05);
            border-radius: 4px;
            color: white;
            text-decoration: none;
            transition: all 0.2s ease;
            border-left: 3px solid transparent;
            cursor: pointer;
            position: relative;
        }
        
        .topic-item:hover {
            background: rgba(255,255,255,0.1);
        }
        
        .topic-item.active {
            background: #3498db;
            border-left-color: #1abc9c;
        }
        
        .topic-name {
            font-size: 1rem;
            display: block;
        }
        
        .exercises-container {
            margin-left: 10px;
            margin-top: 5px;
            margin-bottom: 10px;
            display: none;
            border-left: 2px solid #3498db;
            padding-left: 10px;
        }
        
        .exercise-item {
            padding: 8px 10px;
            margin-bottom: 3px;
            background: rgba(255,255,255,0.03);
            border-radius: 3px;
            cursor: pointer;
            font-size: 0.9rem;
            transition: all 0.2s ease;
        }
        
        .exercise-item:hover {
            background: rgba(255,255,255,0.08);
        }
        
        .exercise-item.active {
            background: #2ecc71;
            color: white;
        }
        
        .no-exercises {
            color: #95a5a6;
            font-size: 0.85rem;
            padding: 8px 10px;
            font-style: italic;
        }
        
        .exercise-count {
            position: absolute;
            right: 10px;
            top: 50%;
            transform: translateY(-50%);
            background: rgba(255,255,255,0.1);
            padding: 2px 8px;
            border-radius: 10px;
            font-size: 0.8rem;
            min-width: 20px;
            text-align: center;
        }
        
        .sidebar::-webkit-scrollbar {
            width: 5px;
        }
        
        .sidebar::-webkit-scrollbar-track {
            background: rgba(255,255,255,0.1);
        }
        
        .sidebar::-webkit-scrollbar-thumb {
            background: rgba(255,255,255,0.3);
            border-radius: 2px;
        }
        
        .d-block {
            display: block !important;
        }
        
        .main-content {
            flex: 1;
            padding: 30px;
            overflow-y: auto;
            height: 100vh;
        }
        
        .exercise-title {
            font-size: 1.5rem;
            margin-bottom: 20px;
            color: #2c3e50;
        }
        
        .exercise-content-container {
            background: #f8f9fa;
            padding: 25px;
            border-radius: 8px;
            border-left: 4px solid #3498db;
        }
        
        .exercise-text {
            font-size: 1rem;
            line-height: 1.6;
            color: #333;
            margin-bottom: 20px;
        }
        
        .code-template {
            padding: 15px;
            background: #2c3e50;
            color: #ecf0f1;
            border-radius: 5px;
            font-family: 'Courier New', monospace;
            white-space: pre-wrap;
            margin-top: 15px;
            margin-bottom: 20px;
        }
        
        .answer-section {
            margin-top: 25px;
            padding-top: 20px;
            border-top: 2px solid #eee;
        }
        
        .answer-row {
            display: flex;
            align-items: center;
            gap: 15px;
            margin-bottom: 15px;
        }
        
        .answer-input-container {
            display: flex;
            align-items: center;
            gap: 10px;
            width: 100%;
        }
        
        .answer-input {
            padding: 10px 15px;
            border: 2px solid #ddd;
            border-radius: 6px;
            font-size: 1rem;
            font-family: 'Courier New', monospace;
            background: white;
            flex: 1;
        }
        
        .answer-input:focus {
            outline: none;
            border-color: #3498db;
        }
        
        .answer-buttons {
            display: flex;
            gap: 10px;
        }
        
        .submit-btn {
            background: #2ecc71;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 6px;
            font-size: 1rem;
            cursor: pointer;
        }
        
        .show-btn {
            background: #3498db;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 6px;
            font-size: 1rem;
            cursor: pointer;
        }
        
        .submit-btn:hover {
            background: #27ae60;
        }
        
        .show-btn:hover {
            background: #2980b9;
        }
        
        .result-message {
            margin-top: 15px;
            padding: 10px 15px;
            border-radius: 6px;
            font-size: 0.95rem;
        }
        
        .result-correct {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }
        
        .result-incorrect {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }
        
        .clue-box {
            margin-top: 15px;
            padding: 10px 15px;
            background-color: #fff3cd;
            color: #856404;
            border: 1px solid #ffeaa7;
            border-radius: 6px;
            font-size: 0.95rem;
        }
        
        .correct-answer {
            margin-top: 10px;
            padding: 8px 12px;
            background-color: #e8f4fc;
            color: #0c5460;
            border: 1px solid #bee5eb;
            border-radius: 4px;
            font-size: 0.9rem;
            font-family: 'Courier New', monospace;
        }
        
        .next-btn-container {
            margin-top: 15px;
            text-align: center;
        }
        
        .next-btn {
            background: #9b59b6;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 6px;
            font-size: 1rem;
            cursor: pointer;
        }
        
        .next-btn:hover {
            background: #8e44ad;
        }
        
        .hidden {
            display: none;
        }
    </style>
</head>
<body>
    @if(isset($firstExercise) && $firstExercise)
        <input type="hidden" id="initial-exercise-id" value="{{ $firstExercise->id }}">
    @endif
    
    <div class="sidebar">
        <div class="topics-title">Темы PHP курса</div>
        
        @foreach($topics as $index => $topic)
            @php
                $isActive = $index == 0 ? 'active' : '';
                $topicId = $topic->id;
                $exercises = $topic->exercises ?? collect();
                $exerciseCount = $exercises->count();
            @endphp
            
            <div class="topic-item {{ $isActive }}" data-topic-id="{{ $topicId }}" data-action="toggle-topic">
                <span class="topic-name">{{ $topic->name }}</span>
                @if($exerciseCount > 0)
                    <span class="exercise-count">{{ $exerciseCount }}</span>
                @endif
            </div>
            
            <div class="exercises-container {{ $index == 0 ? 'd-block' : '' }}" id="exercises-{{ $topicId }}">
                @forelse($exercises as $exercise)
                    <div class="exercise-item" data-exercise-id="{{ $exercise->id }}" data-action="select-exercise">
                        {{ $exercise->name }}
                    </div>
                @empty
                    <div class="no-exercises">Нет упражнений</div>
                @endforelse
            </div>
        @endforeach
    </div>

    <div class="main-content" id="main-content">
        @if(isset($firstExercise) && $firstExercise)
            <div id="exercise-content">
                <h1 class="exercise-title" id="exercise-title">{{ $firstExercise->name }}</h1>
                
                <div class="exercise-content-container">
                    <div class="exercise-text" id="exercise-text">{!! nl2br(e($firstExercise->text)) !!}</div>
                    
                    @if($firstExercise->code_template)
                        <pre class="code-template" id="code-template">{{ $firstExercise->code_template }}</pre>
                    @endif
                    
                    <div class="answer-section">
                        <div class="answer-row">
                            <div class="answer-input-container">
                                <input type="text" class="answer-input" id="answer" placeholder="Введите ваш ответ..." autocomplete="off">
                                
                                <div class="answer-buttons">
                                    <button type="button" class="submit-btn" onclick="submitAnswer()">
                                        Отправить >
                                    </button>
                                    <button type="button" class="show-btn" onclick="showClue()">
                                        Показать подсказку
                                    </button>
                                </div>
                            </div>
                        </div>
                        
                        <div id="result-message" class="hidden"></div>
                        <div id="clue-box" class="clue-box hidden"></div>
                        <div id="correct-answer" class="correct-answer hidden"></div>
                    
                        <div id="next-exercise-container" class="next-btn-container hidden">
                            <button type="button" class="next-btn" onclick="loadNextExercise()">
                                Следующее упражнение 
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        @else
            <div class="exercise-content-container">
                <p>Выберите упражнение из списка слева</p>
            </div>
        @endif
    </div>

    <script>
        let currentExerciseId = null;
        const initialExerciseIdInput = document.getElementById('initial-exercise-id');
        if (initialExerciseIdInput) {
            currentExerciseId = initialExerciseIdInput.value;
        }
        
        const csrfToken = document.querySelector('meta[name="csrf-token"]').content;
        
        document.addEventListener('click', function(event) {
            const target = event.target.closest('[data-action]');
            
            if (!target) return;
            
            const action = target.getAttribute('data-action');
            
            if (action === 'toggle-topic') {
                const topicId = target.getAttribute('data-topic-id');
                const exercisesContainer = document.getElementById('exercises-' + topicId);
                
                if (!exercisesContainer) return;
                
                document.querySelectorAll('.topic-item').forEach(topic => topic.classList.remove('active'));
                target.classList.add('active');
                
                if (exercisesContainer.style.display === 'block' || exercisesContainer.classList.contains('d-block')) {
                    exercisesContainer.style.display = 'none';
                    exercisesContainer.classList.remove('d-block');
                } else {
                    document.querySelectorAll('.exercises-container').forEach(container => {
                        container.style.display = 'none';
                        container.classList.remove('d-block');
                    });
                    
                    exercisesContainer.style.display = 'block';
                    exercisesContainer.classList.add('d-block');
                }
            }
            
            if (action === 'select-exercise') {
                const exerciseId = target.getAttribute('data-exercise-id');
                
                document.querySelectorAll('.exercise-item').forEach(ex => ex.classList.remove('active'));
                target.classList.add('active');
                
                loadExercise(exerciseId);
            }
        });
        
        async function loadExercise(exerciseId) {
            try {
                const response = await fetch(`/exercises/${exerciseId}`);
                if (!response.ok) throw new Error('Network response was not ok');
                
                const data = await response.json();
                
                currentExerciseId = data.id;
                document.getElementById('exercise-title').textContent = data.name;
                document.getElementById('exercise-text').textContent = data.text;
                
                const codeTemplate = document.getElementById('code-template');
                if (data.code_template) {
                    codeTemplate.textContent = data.code_template;
                    codeTemplate.style.display = 'block';
                } else {
                    codeTemplate.style.display = 'none';
                }
                
                document.getElementById('answer').value = '';
                hideResult();
                hideClue();
                hideCorrectAnswer();
                hideNextExerciseButton();
                document.getElementById('answer').focus();
            } catch (error) {
                console.error('Error loading exercise:', error);
                alert('Ошибка загрузки упражнения');
            }
        }
        
        async function submitAnswer() {
            if (!currentExerciseId) {
                alert('Сначала выберите упражнение');
                return;
            }
            
            const answerInput = document.getElementById('answer');
            const answer = answerInput.value.trim();
            
            if (!answer) {
                alert('Пожалуйста, введите ответ');
                answerInput.focus();
                return;
            }
            
            try {
                const formData = new FormData();
                formData.append('_token', csrfToken);
                formData.append('answer', answer);
                
                const response = await fetch(`/exercises/${currentExerciseId}/check`, {
                    method: 'POST',
                    body: formData
                });
                
                if (!response.ok) throw new Error('Network response was not ok');
                
                const data = await response.json();
                showResult(data);
                if (data.correct) {
                    await checkForNextExercise();
                }
            } catch (error) {
                console.error('Error submitting answer:', error);
                alert('Ошибка отправки ответа');
            }
        }
        
        async function checkForNextExercise() {
            try {
                const response = await fetch(`/exercises/${currentExerciseId}/next`);
                if (!response.ok) throw new Error('Network response was not ok');
                
                const data = await response.json();
                
                if (data.success && data.next_exercise) {
                    document.getElementById('next-exercise-container').classList.remove('hidden');
                } else {
                    const resultDiv = document.getElementById('result-message');
                    resultDiv.innerHTML += '<br><br><strong>Поздравляем! Вы завершили все упражнения!</strong>';
                }
            } catch (error) {
                console.error('Error checking next exercise:', error);
            }
        }
        
        async function loadNextExercise() {
            try {
                const response = await fetch(`/exercises/${currentExerciseId}/next`);
                if (!response.ok) throw new Error('Network response was not ok');
                
                const data = await response.json();
                
                if (data.success && data.next_exercise) {
                    loadExercise(data.next_exercise.id);
                    
                    const exerciseElement = document.querySelector(`[data-exercise-id="${data.next_exercise.id}"]`);
                    if (exerciseElement) {
                        document.querySelectorAll('.exercise-item').forEach(ex => ex.classList.remove('active'));
                        exerciseElement.classList.add('active');
                        const topicItem = exerciseElement.closest('.exercises-container');
                        if (topicItem && topicItem.style.display !== 'block') {
                            topicItem.style.display = 'block';
                            topicItem.classList.add('d-block');
                            
                            
                            const topicId = topicItem.id.replace('exercises-', '');
                            const topicElement = document.querySelector(`[data-topic-id="${topicId}"]`);
                            if (topicElement) {
                                document.querySelectorAll('.topic-item').forEach(topic => topic.classList.remove('active'));
                                topicElement.classList.add('active');
                            }
                        }
                    }
                }
            } catch (error) {
                console.error('Error loading next exercise:', error);
                alert('Ошибка загрузки следующего упражнения');
            }
        }
        
        async function showClue() {
            if (!currentExerciseId) {
                alert('Сначала выберите упражнение');
                return;
            }
            
            try {
                const response = await fetch(`/exercises/${currentExerciseId}/clue`);
                if (!response.ok) throw new Error('Network response was not ok');
                
                const data = await response.json();
                const clueBox = document.getElementById('clue-box');
                clueBox.textContent = 'Подсказка: ' + data.clue;
                clueBox.classList.remove('hidden');
            } catch (error) {
                console.error('Error getting clue:', error);
                alert('Ошибка получения подсказки');
            }
        }
        
        function showResult(data) {
            const resultDiv = document.getElementById('result-message');
            const clueBox = document.getElementById('clue-box');
            const correctAnswerDiv = document.getElementById('correct-answer');
            
            
            clueBox.classList.add('hidden');
            correctAnswerDiv.classList.add('hidden');
            
            if (data.correct) {
                resultDiv.className = 'result-message result-correct';
                resultDiv.innerHTML = '<strong>Правильно!</strong> Ваш ответ верный.';
            } else {
                resultDiv.className = 'result-message result-incorrect';
                resultDiv.innerHTML = '<strong>Неправильно!</strong> Попробуйте еще раз.';
                
                document.getElementById('answer').value = '';
                document.getElementById('answer').focus();
            }
            
            resultDiv.classList.remove('hidden');
        }
        
        function hideResult() {
            document.getElementById('result-message').classList.add('hidden');
        }
        
        function hideClue() {
            document.getElementById('clue-box').classList.add('hidden');
        }
        
        function hideCorrectAnswer() {
            document.getElementById('correct-answer').classList.add('hidden');
        }
        
        function hideNextExerciseButton() {
            document.getElementById('next-exercise-container').classList.add('hidden');
        }
        
        document.addEventListener('DOMContentLoaded', function() {
            const answerInput = document.getElementById('answer');
            if (answerInput) {
                answerInput.focus();
                answerInput.addEventListener('keypress', function(event) {
                    if (event.key === 'Enter') {
                        event.preventDefault();
                        submitAnswer();
                    }
                });
            }
            
            const firstTopic = document.querySelector('.topic-item[data-topic-id]');
            if (firstTopic) {
                const topicId = firstTopic.getAttribute('data-topic-id');
                const exercisesContainer = document.getElementById('exercises-' + topicId);
                if (exercisesContainer && exercisesContainer.querySelector('.exercise-item')) {
                    exercisesContainer.style.display = 'block';
                    exercisesContainer.classList.add('d-block');
                }
            }
        });
    </script>
</body>
</html>