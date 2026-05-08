<?php
require_once 'db.php';

$q1_options = ["검색 엔진 (Google, Naver 등)", "SNS (Instagram, Facebook, Threads 등)", "지인 추천", "포트폴리오/작품 링크", "우연히 발견", "기타"];
$q1_others = ["유튜브 코딩 채널에서 링크 탔어요", "개발자 커뮤니티 (Okky) 추천글", "오픈카톡방 공유 링크", "기술 블로그 타고 옴"];

$q2_options = ["바이브 코딩 학습 자료", "디자인/일러스트 작품", "강의/워크샵 정보", "교수/전문가 프로필", "프로젝트 협업 문의", "그냥 둘러보기"];

$q3_options = ["매우 인상적이고 독창적", "매우 인상적이고 독창적", "깔끔하고 전문적", "깔끔하고 전문적", "깔끔하고 전문적", "평범하지만 무난함", "약간 혼란스러움"];

$q4_options = ["매우 쉬웠다 (직관적)", "매우 쉬웠다 (직관적)", "쉬웠다 (조금 탐색 필요)", "쉬웠다 (조금 탐색 필요)", "보통이다", "어려웠다 (구조 파악 힘듦)"];

$q5_texts = [
    "바이브 코딩 튜토리얼이 정말 자세하고 친절해서 놀랐습니다! 처음 시작하는 사람들도 쉽게 따라할 수 있을 것 같아요. ☺️ 너무 유익한 시간이었습니다.",
    "디자인 포트폴리오 섹션의 애니메이션이 너무 부드럽고 예뻤습니다. 특히 다크 모드 색감이 완전 제 취향이에요! 참고해서 제 포폴도 꾸며보고 싶네요.",
    "전반적으로 깔끔하고 속도가 빨라서 쾌적하게 둘러보았습니다. 다음번 오프라인 강의 일정이 나오면 꼭 신청하고 싶어요~ 항상 응원합니다!",
    "프로젝트 갤러리에서 본 최신 작업물들이 무척 흥미로웠습니다. 실무에 바로 적용해볼 만한 인사이트를 많이 얻어갑니다. 멋진 자료 공유 감사합니다.",
    "글래스모피즘(Glassmorphism) 기반의 웹 디자인이 정말 세련됐어요. 개발과 디자인 두 마리 토끼를 다 잡으신 것 같아 부럽습니다.👍",
    "학습 자료가 레벨별, 카테고리별로 너무 잘 정리되어 있어서 원하는 내용을 헤매지 않고 바로 찾을 수 있었어요. 정말 꿀단지 같은 사이트네요!",
    "UI가 매우 직관적이고 폰트 가독성도 좋습니다. 특히 모바일 환경에서도 전혀 깨짐 없이 예쁘게 보여서 개발자님의 꼼꼼함이 돋보였습니다.",
    "우연히 지인 추천으로 둘러보러 왔는데, 제공해주시는 콘텐츠 퀄리티가 너무 알차서 시간 가는 줄 모르고 읽고 있네요 ㅎㅎ 훌륭합니다.",
    "전문가 프로필과 진행하신 프로젝트 연혁을 보니 정말 대단하시네요. 나중에 기회가 닿는다면 저희 팀과 프로젝트 협업을 논의해보고 싶습니다!",
    "블로그 쪽에 올라온 트러블슈팅 글 덕분에 며칠 동안 앓고 있던 버그를 드디어 해결했습니다 ㅠㅠㅠㅠ 진심으로 감사드려요 적게 일하고 많이 버세요!",
    "사이트 전체적으로 퍼포먼스가 상당히 좋네요. 코딩 플레이그라운드 같은 실습 기능이 추가되면 더 완벽해질 것 같습니다.",
    "깔끔하고 좋습니다. 자주 방문할게요!",
    "코딩 학습 자료 퀄리티가 유료 강의 못지않습니다. 이런 고급 정보를 무료로 풀어주셔서 너무 감사해요.",
    "디자인 톤앤매너가 너무 마음에 들어요. UX/UI를 어떻게 기획하셨는지 그 과정도 나중에 블로그 글로 보고 싶습니다.",
    "전체적으로 좋았는데 처음 진입했을 때 메뉴 구조가 약간 복잡하게 느껴지기도 했어요. 그래도 정보량 대비 정리는 잘 되어있습니다.",
    "우와! 이런 멋진 사이트를 이제야 알게 되다니.. 뉴스레터 구독 기능 생기면 1빠로 구독할게요!",
    "개발 공부 시작한지 얼마 안 된 뉴비인데 여기서 많은 용기를 얻고 갑니다! 튜토리얼 스텝바이스텝 설명이 진짜 최고예요.",
    "다양한 워크샵 정보들이 잘 정리되어 있어 일정 관리하기 편했습니다.",
    "작품 갤러리 로딩 속도가 조금만 더 빠르면 좋을 것 같긴 한데, 이미지 화질이 워낙 좋아서 이해는 갑니다. 너무 예뻐요!",
    "친절한 설명과 예제 코드 덕분에 이해가 쏙쏙 됩니다. 앞으로도 좋은 콘텐츠 부탁드립니다! 화이팅! 🔥"
];

$q6_options = ["온라인 코딩 에디터/플레이그라운드", "강의 일정/신청 시스템", "커뮤니티/댓글 기능", "작품 다운로드/공유 기능", "뉴스레터 구독", "기타"];
$q6_others = ["다크/라이트 모드 토글 버튼", "사용자 간 질의응답 게시판", "오픈소스 기여 안내 페이지", "정기 후원 기능"];

for($i=1; $i<=50; $i++) {
    $q1_path = $q1_options[array_rand($q1_options)];
    $q1_other = ($q1_path === "기타") ? $q1_others[array_rand($q1_others)] : "";

    $num_q2 = rand(1, 3);
    $q2_keys = array_rand($q2_options, $num_q2);
    if (!is_array($q2_keys)) $q2_keys = [$q2_keys];
    $q2_info = [];
    foreach($q2_keys as $k) {
        $q2_info[] = $q2_options[$k];
    }
    $q2_json = json_encode($q2_info, JSON_UNESCAPED_UNICODE);

    $q3_impression = $q3_options[array_rand($q3_options)];
    $q4_easy = $q4_options[array_rand($q4_options)];
    $q5_impressive = $q5_texts[array_rand($q5_texts)];

    $num_q6 = rand(0, 3);
    $q6_info = [];
    $q6_other_val = "";
    if ($num_q6 > 0) {
        $q6_keys = array_rand($q6_options, $num_q6);
        if (!is_array($q6_keys)) $q6_keys = [$q6_keys];
        foreach($q6_keys as $k) {
            $q6_info[] = $q6_options[$k];
            if ($q6_options[$k] === "기타") {
                $q6_other_val = $q6_others[array_rand($q6_others)];
            }
        }
    }
    $q6_json = json_encode($q6_info, JSON_UNESCAPED_UNICODE);

    // Recommend score biased towards 7-10
    $weights = [5, 6, 7, 7, 8, 8, 8, 9, 9, 9, 10, 10, 10, 10];
    $q7_recommend = $weights[array_rand($weights)];

    // Random created_at within last 30 days
    $days_ago = rand(0, 30);
    $hours = rand(0, 23);
    $minutes = rand(0, 59);
    $seconds = rand(0, 59);
    $created_at = date("Y-m-d H:i:s", strtotime("-$days_ago days -$hours hours -$minutes minutes -$seconds seconds"));

    $stmt = $pdo->prepare("INSERT INTO responses (q1_path, q1_other, q2_info, q3_impression, q4_easy, q5_impressive, q6_features, q6_other, q7_recommend, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?)");
    $stmt->execute([$q1_path, $q1_other, $q2_json, $q3_impression, $q4_easy, $q5_impressive, $q6_json, $q6_other_val, $q7_recommend, $created_at]);
}

echo "Successfully inserted 50 realistic responses!\n";
?>
