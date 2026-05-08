<!DOCTYPE html>
<html lang="ko">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>웹사이트 방문 피드백</title>
    <link href="https://fonts.googleapis.com/css2?family=Outfit:wght@300;400;600;800&family=Noto+Sans+KR:wght@300;400;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --bg-color: #0f111a;
            --card-bg: rgba(255, 255, 255, 0.03);
            --card-border: rgba(255, 255, 255, 0.08);
            --primary: #7c3aed;
            --primary-glow: rgba(124, 58, 237, 0.5);
            --secondary: #ec4899;
            --text-main: #f8fafc;
            --text-muted: #94a3b8;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Noto Sans KR', 'Outfit', sans-serif;
            background-color: var(--bg-color);
            color: var(--text-main);
            line-height: 1.6;
            min-height: 100vh;
            background-image: 
                radial-gradient(circle at 15% 50%, rgba(124, 58, 237, 0.15) 0%, transparent 50%),
                radial-gradient(circle at 85% 30%, rgba(236, 72, 153, 0.15) 0%, transparent 50%);
            background-attachment: fixed;
        }

        .container {
            max-width: 800px;
            margin: 0 auto;
            padding: 3rem 1.5rem;
        }

        .header {
            text-align: center;
            margin-bottom: 3rem;
        }

        h1 {
            font-family: 'Outfit', 'Noto Sans KR', sans-serif;
            font-size: 2.5rem;
            font-weight: 800;
            margin-bottom: 1rem;
            background: linear-gradient(to right, var(--primary), var(--secondary));
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            text-shadow: 0 0 30px rgba(124, 58, 237, 0.3);
        }

        .subtitle {
            color: var(--text-muted);
            font-size: 1.1rem;
        }

        .survey-card {
            background: var(--card-bg);
            border: 1px solid var(--card-border);
            border-radius: 20px;
            padding: 2.5rem;
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            box-shadow: 0 25px 50px -12px rgba(0, 0, 0, 0.5);
        }

        .question-group {
            margin-bottom: 2.5rem;
            padding-bottom: 2.5rem;
            border-bottom: 1px solid rgba(255,255,255,0.05);
        }

        .question-group:last-child {
            border-bottom: none;
            margin-bottom: 0;
            padding-bottom: 0;
        }

        .question-title {
            font-size: 1.2rem;
            font-weight: 700;
            margin-bottom: 1rem;
            color: #fff;
        }

        .options {
            display: flex;
            flex-direction: column;
            gap: 0.8rem;
        }

        .option-label {
            display: flex;
            align-items: center;
            cursor: pointer;
            padding: 0.8rem 1rem;
            border-radius: 10px;
            background: rgba(255, 255, 255, 0.02);
            border: 1px solid rgba(255, 255, 255, 0.05);
            transition: all 0.3s ease;
        }

        .option-label:hover {
            background: rgba(255, 255, 255, 0.05);
            border-color: rgba(124, 58, 237, 0.3);
            transform: translateY(-2px);
        }

        input[type="radio"], input[type="checkbox"] {
            margin-right: 1rem;
            accent-color: var(--primary);
            width: 1.2rem;
            height: 1.2rem;
        }

        .text-input {
            width: 100%;
            padding: 1rem;
            background: rgba(0, 0, 0, 0.2);
            border: 1px solid var(--card-border);
            border-radius: 10px;
            color: #fff;
            font-family: inherit;
            font-size: 1rem;
            transition: all 0.3s;
            margin-top: 0.5rem;
        }

        .text-input:focus {
            outline: none;
            border-color: var(--primary);
            box-shadow: 0 0 15px rgba(124, 58, 237, 0.2);
        }

        textarea.text-input {
            resize: vertical;
            min-height: 120px;
        }

        .other-input {
            display: none;
            margin-top: 0.5rem;
        }

        /* Range Slider Styling */
        .range-container {
            padding: 1rem 0;
        }
        
        input[type="range"] {
            -webkit-appearance: none;
            width: 100%;
            height: 8px;
            background: rgba(255,255,255,0.1);
            border-radius: 4px;
            outline: none;
            margin: 1.5rem 0;
        }

        input[type="range"]::-webkit-slider-thumb {
            -webkit-appearance: none;
            appearance: none;
            width: 24px;
            height: 24px;
            border-radius: 50%;
            background: var(--primary);
            cursor: pointer;
            box-shadow: 0 0 15px var(--primary-glow);
            transition: transform 0.2s;
        }

        input[type="range"]::-webkit-slider-thumb:hover {
            transform: scale(1.2);
        }

        .range-labels {
            display: flex;
            justify-content: space-between;
            color: var(--text-muted);
            font-size: 0.9rem;
        }

        .range-value {
            text-align: center;
            font-size: 2rem;
            font-weight: 800;
            color: var(--primary);
            margin-top: 0.5rem;
        }

        .submit-btn {
            width: 100%;
            padding: 1.2rem;
            margin-top: 2rem;
            background: linear-gradient(135deg, var(--primary), var(--secondary));
            border: none;
            border-radius: 12px;
            color: white;
            font-size: 1.2rem;
            font-weight: 700;
            cursor: pointer;
            transition: all 0.3s;
            box-shadow: 0 10px 20px rgba(124, 58, 237, 0.3);
            font-family: inherit;
        }

        .submit-btn:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 25px rgba(124, 58, 237, 0.5);
        }

        @media (max-width: 600px) {
            .survey-card {
                padding: 1.5rem;
            }
            h1 {
                font-size: 2rem;
            }
        }
    </style>
</head>
<body>
    <div class="container">
        <header class="header">
            <h1>홈페이지 방문 피드백</h1>
            <p class="subtitle">소중한 시간 내어 피드백 주셔서 감사합니다.<br>여러분의 의견은 더 나은 사이트를 만드는 데 큰 도움이 됩니다.</p>
        </header>

        <form action="submit.php" method="POST" class="survey-card">
            
            <!-- Q1 -->
            <div class="question-group">
                <div class="question-title">1. 어떤 경로로 이 사이트를 방문하셨나요?</div>
                <div class="options">
                    <label class="option-label"><input type="radio" name="q1_path" value="검색 엔진 (Google, Naver 등)" required> 검색 엔진 (Google, Naver 등)</label>
                    <label class="option-label"><input type="radio" name="q1_path" value="SNS (Instagram, Facebook, Threads 등)"> SNS (Instagram, Facebook, Threads 등)</label>
                    <label class="option-label"><input type="radio" name="q1_path" value="지인 추천"> 지인 추천</label>
                    <label class="option-label"><input type="radio" name="q1_path" value="포트폴리오/작품 링크"> 포트폴리오/작품 링크</label>
                    <label class="option-label"><input type="radio" name="q1_path" value="우연히 발견"> 우연히 발견</label>
                    <label class="option-label">
                        <input type="radio" name="q1_path" value="기타" id="q1_other_radio"> 기타
                    </label>
                    <input type="text" name="q1_other" id="q1_other_input" class="text-input other-input" placeholder="기타 경로를 입력해주세요">
                </div>
            </div>

            <!-- Q2 -->
            <div class="question-group">
                <div class="question-title">2. 어떤 정보를 찾으러 오셨나요? <span style="font-size: 0.9rem; color: var(--text-muted); font-weight: normal;">(중복 선택 가능)</span></div>
                <div class="options">
                    <label class="option-label"><input type="checkbox" name="q2_info[]" value="바이브 코딩 학습 자료"> 바이브 코딩 학습 자료</label>
                    <label class="option-label"><input type="checkbox" name="q2_info[]" value="디자인/일러스트 작품"> 디자인/일러스트 작품</label>
                    <label class="option-label"><input type="checkbox" name="q2_info[]" value="강의/워크샵 정보"> 강의/워크샵 정보</label>
                    <label class="option-label"><input type="checkbox" name="q2_info[]" value="교수/전문가 프로필"> 교수/전문가 프로필</label>
                    <label class="option-label"><input type="checkbox" name="q2_info[]" value="프로젝트 협업 문의"> 프로젝트 협업 문의</label>
                    <label class="option-label"><input type="checkbox" name="q2_info[]" value="그냥 둘러보기"> 그냥 둘러보기</label>
                </div>
            </div>

            <!-- Q3 -->
            <div class="question-group">
                <div class="question-title">3. 사이트의 첫인상은 어떠셨나요?</div>
                <div class="options">
                    <label class="option-label"><input type="radio" name="q3_impression" value="매우 인상적이고 독창적" required> 매우 인상적이고 독창적</label>
                    <label class="option-label"><input type="radio" name="q3_impression" value="깔끔하고 전문적"> 깔끔하고 전문적</label>
                    <label class="option-label"><input type="radio" name="q3_impression" value="평범하지만 무난함"> 평범하지만 무난함</label>
                    <label class="option-label"><input type="radio" name="q3_impression" value="약간 혼란스러움"> 약간 혼란스러움</label>
                    <label class="option-label"><input type="radio" name="q3_impression" value="개선이 많이 필요함"> 개선이 많이 필요함</label>
                </div>
            </div>

            <!-- Q4 -->
            <div class="question-group">
                <div class="question-title">4. 원하는 정보를 찾기 쉬웠나요?</div>
                <div class="options">
                    <label class="option-label"><input type="radio" name="q4_easy" value="매우 쉬웠다 (직관적)" required> 매우 쉬웠다 (직관적)</label>
                    <label class="option-label"><input type="radio" name="q4_easy" value="쉬웠다 (조금 탐색 필요)"> 쉬웠다 (조금 탐색 필요)</label>
                    <label class="option-label"><input type="radio" name="q4_easy" value="보통이다"> 보통이다</label>
                    <label class="option-label"><input type="radio" name="q4_easy" value="어려웠다 (구조 파악 힘듦)"> 어려웠다 (구조 파악 힘듦)</label>
                    <label class="option-label"><input type="radio" name="q4_easy" value="찾지 못했다"> 찾지 못했다</label>
                </div>
            </div>

            <!-- Q5 -->
            <div class="question-group">
                <div class="question-title">5. 가장 인상 깊었거나 유용했던 콘텐츠는?</div>
                <p style="font-size:0.9rem; color:var(--text-muted); margin-bottom:1rem;">예: 바이브 코딩 튜토리얼, 프로젝트 갤러리, 블로그 글 제목 등 구체적으로 적어주세요.</p>
                <textarea name="q5_impressive" class="text-input" placeholder="자유롭게 작성해주세요..."></textarea>
            </div>

            <!-- Q6 -->
            <div class="question-group">
                <div class="question-title">6. 이 사이트에 추가되었으면 하는 기능이나 콘텐츠는? <span style="font-size: 0.9rem; color: var(--text-muted); font-weight: normal;">(중복 선택 가능)</span></div>
                <div class="options">
                    <label class="option-label"><input type="checkbox" name="q6_features[]" value="온라인 코딩 에디터/플레이그라운드"> 온라인 코딩 에디터/플레이그라운드</label>
                    <label class="option-label"><input type="checkbox" name="q6_features[]" value="강의 일정/신청 시스템"> 강의 일정/신청 시스템</label>
                    <label class="option-label"><input type="checkbox" name="q6_features[]" value="커뮤니티/댓글 기능"> 커뮤니티/댓글 기능</label>
                    <label class="option-label"><input type="checkbox" name="q6_features[]" value="작품 다운로드/공유 기능"> 작품 다운로드/공유 기능</label>
                    <label class="option-label"><input type="checkbox" name="q6_features[]" value="뉴스레터 구독"> 뉴스레터 구독</label>
                    <label class="option-label">
                        <input type="checkbox" name="q6_features[]" value="기타" id="q6_other_check"> 기타
                    </label>
                    <input type="text" name="q6_other" id="q6_other_input" class="text-input other-input" placeholder="기타 기능을 입력해주세요">
                </div>
            </div>

            <!-- Q7 -->
            <div class="question-group">
                <div class="question-title">7. 이 사이트를 다른 사람에게 추천하실 의향이 있나요?</div>
                <div class="range-container">
                    <input type="range" name="q7_recommend" min="0" max="10" value="5" id="recommend_slider">
                    <div class="range-labels">
                        <span>0 (절대 아니다)</span>
                        <span>5 (보통)</span>
                        <span>10 (적극 추천)</span>
                    </div>
                    <div class="range-value" id="range_display">5</div>
                </div>
            </div>

            <button type="submit" class="submit-btn">피드백 제출하기</button>
            <p style="text-align:center; color:var(--text-muted); margin-top:1.5rem; font-size:0.9rem;">
                소중한 피드백은 사이트 개선에 직접 반영됩니다. 감사합니다!
            </p>
        </form>
    </div>

    <script>
        // Handle 'Other' inputs visibility
        document.querySelectorAll('input[name="q1_path"]').forEach(radio => {
            radio.addEventListener('change', (e) => {
                document.getElementById('q1_other_input').style.display = 
                    e.target.id === 'q1_other_radio' ? 'block' : 'none';
                if(e.target.id === 'q1_other_radio') document.getElementById('q1_other_input').focus();
            });
        });

        document.getElementById('q6_other_check').addEventListener('change', (e) => {
            document.getElementById('q6_other_input').style.display = 
                e.target.checked ? 'block' : 'none';
            if(e.target.checked) document.getElementById('q6_other_input').focus();
        });

        // Handle Range Slider display
        const slider = document.getElementById('recommend_slider');
        const display = document.getElementById('range_display');
        slider.addEventListener('input', (e) => {
            display.textContent = e.target.value;
        });
    </script>
</body>
</html>
