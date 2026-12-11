<?php

declare(strict_types=1);

require_once __DIR__ . '/../config/includes/auth.php';
require_once __DIR__ . '/../config/includes/lang.php';

$pageTitle = 'नाम जुराउूने तरिका';
require __DIR__ . '/../config/includes/header.php';
?>

<div class="page-head">
  <h1>नाम जुराउूने तरिका</h1>
  <p class="muted">स्वरसिद्धान्त अनुसार बच्चाको नाम जन्म नक्षत्र र पदसँग कसरी जुराउने हुन्छ — यहाँ विधि, नामको पहिलो अक्षरबाट राशि थाहा पाउने तालिका र २८ नक्षत्रको नामाक्षर तालिका दिइएको छ।</p>
</div>

<div class="card mb-1">
  <h2>नामको पहिलो अक्षरबाट राशि थाहा पाउनुहोस्</h2>
  <p class="muted">नाम कुन अक्षरबाट सुरु हुन्छ हेर्नुहोस् — त्यही अक्षर भएको राशि तलको तालिकामा छ।</p>
  <div class="table-wrap">
    <table>
      <thead>
        <tr><th>नं.</th><th>राशि</th><th>नाम सुरु हुने अक्षर</th></tr>
      </thead>
      <tbody>
        <tr><td>१</td><td>मेष</td><td>चु, चे, चो, ला, ली, लु, ले, लो, अ</td></tr>
        <tr><td>२</td><td>वृषभ</td><td>इ, उ, ए, ओ, बा, बी, बु, बे, बो</td></tr>
        <tr><td>३</td><td>मिथुन</td><td>का, की, कु, घ, ङ, छ, के, को, ह</td></tr>
        <tr><td>४</td><td>कर्क</td><td>ही, हु, हे, हो, डा, डी, डु, डे, डो</td></tr>
        <tr><td>५</td><td>सिंह</td><td>मा, मी, मु, मे, मो, टा, टी, टु, टे</td></tr>
        <tr><td>६</td><td>कन्या</td><td>टो, पा, पी, पू, ष, ण, ठ, पे, पो</td></tr>
        <tr><td>७</td><td>तुला</td><td>रा, री, रु, रे, रो, ता, ती, तू, ते</td></tr>
        <tr><td>८</td><td>वृश्चिक</td><td>तो, ना, नी, नू, ने, नो, या, यी, यू</td></tr>
        <tr><td>९</td><td>धनु</td><td>ये, यो, भा, भी, भू, धा, फा, ढा, भे</td></tr>
        <tr><td>१०</td><td>मकर</td><td>भो, जा, जी, खी, खू, खे, खो, गा, गी</td></tr>
        <tr><td>११</td><td>कुम्भ</td><td>गु, गे, गो, सा, सी, सू, से, सो, दा</td></tr>
        <tr><td>१२</td><td>मीन</td><td>दी, दू, थ, झ, ञ, दे, दो, चा, ची</td></tr>
      </tbody>
    </table>
  </div>
</div>

<div class="card mb-1">
  <h2>नाम कसरी जोडिन्छ?</h2>
  <ul class="plain">
    <li><strong>१. जन्म नक्षत्र र पद निकाल्ने:</strong> जन्मको समय र ठाउँमा चन्द्रको अवस्थाबाट नक्षत्र निकालिन्छ। प्रत्येक नक्षत्र <strong>१३°२०'</strong> लामो हुन्छ र यसका ४ पद (चरण) हुन्छन् — प्रत्येक पद <strong>३°२०'</strong> को।</li>
    <li><strong>२. त्यस पदको अक्षरबाट नाम सुरु गर्ने:</strong> बच्चाको नामको पहिलो ध्वनि तालिकाको त्यही पदको अक्षरबाट सुरु हुनुपर्छ।</li>
    <li><strong>३. उदाहरण:</strong> चन्द्र अंश १२५° भए → १२५ ÷ १३.३३ = ९.३७ → १० औँ नक्षत्र <strong>मघा</strong>, भित्र ५° बाँकी → ५ ÷ ३.३३ = १.५ → <strong>पद २</strong> → अक्षर <strong>मी</strong> → नाम "मी..." बाट सुरु (जस्तै: मीरा, मीना)।</li>
    <li><strong>४. थप कुरा:</strong> नामको अन्तिम अक्षर पनि शुभ स्वरमा राख्ने चलन छ। नाम लेख्दा लिपि होइन <strong>उच्चारण (ध्वनि)</strong> निर्णायक हुन्छ।</li>
  </ul>
</div>

<div class="card mb-1">
  <h2>२८ नक्षत्र — राशि, नामाक्षर र गण तालिका</h2>
  <div class="table-wrap">
    <table>
      <thead>
        <tr><th>#</th><th>नक्षत्र</th><th>राशि</th><th>पद १</th><th>पद २</th><th>पद ३</th><th>पद ४</th><th>गण</th></tr>
      </thead>
      <tbody>
        <tr><td>१</td><td>अश्विनी</td><td>मेष</td><td>चु (Chu)</td><td>चे (Che)</td><td>चो (Cho)</td><td>ला (Laa)</td><td>देवः</td></tr>
        <tr><td>२</td><td>भरणी</td><td>मेष</td><td>ली (Lee)</td><td>लू (Loo)</td><td>ले (Le)</td><td>लो (Lo)</td><td>नरः</td></tr>
        <tr><td>३</td><td>कृत्तिका</td><td>मेष (पद १), वृषभ (पद २–४)</td><td>अ (A)</td><td>ई (Ee)</td><td>उ (U)</td><td>ए (E)</td><td>राक्षसः</td></tr>
        <tr><td>४</td><td>रोहिणी</td><td>वृषभ</td><td>ओ (O)</td><td>वा (Vaa)</td><td>वी (Vee)</td><td>वु (Vu)</td><td>नरः</td></tr>
        <tr><td>५</td><td>मृगशिरा</td><td>वृषभ (१–२), मिथुन (३–४)</td><td>वे (Ve)</td><td>वो (Vo)</td><td>का (Kaa)</td><td>की (Kee)</td><td>देवः</td></tr>
        <tr><td>६</td><td>आर्द्रा</td><td>मिथुन</td><td>कु (Ku)</td><td>घ (Gha)</td><td>ङ (Ing)</td><td>छ (Chha)</td><td>नरः</td></tr>
        <tr><td>७</td><td>पुनर्वसु</td><td>मिथुन (१–२), कर्क (३–४)</td><td>के (Ke)</td><td>को (Ko)</td><td>हा (Haa)</td><td>ही (Hee)</td><td>देवः</td></tr>
        <tr><td>८</td><td>पुष्य</td><td>कर्क</td><td>हु (Hu)</td><td>हे (He)</td><td>हो (Ho)</td><td>डा (Daa)</td><td>देवः</td></tr>
        <tr><td>९</td><td>अश्लेषा</td><td>कर्क</td><td>डी (Dee)</td><td>डू (Doo)</td><td>डे (De)</td><td>डो (Do)</td><td>राक्षसः</td></tr>
        <tr><td>१०</td><td>मघा</td><td>सिंह</td><td>मा (Maa)</td><td>मी (Mee)</td><td>मू (Moo)</td><td>मे (Me)</td><td>राक्षसः</td></tr>
        <tr><td>११</td><td>पूर्वाफाल्गुनी</td><td>सिंह</td><td>मो (Mo)</td><td>टा (Taa)</td><td>टी (Tee)</td><td>टू (Too)</td><td>नरः</td></tr>
        <tr><td>१२</td><td>उत्तराफाल्गुनी</td><td>सिंह (१–२), कन्या (३–४)</td><td>टे (Te)</td><td>टो (To)</td><td>पा (Paa)</td><td>पी (Pee)</td><td>नरः</td></tr>
        <tr><td>१३</td><td>हस्त</td><td>कन्या</td><td>पू (Poo)</td><td>ष (Sha)</td><td>ण (Na)</td><td>ठ (Tha)</td><td>देवः</td></tr>
        <tr><td>१४</td><td>चित्रा</td><td>कन्या (१–२), तुला (३–४)</td><td>पे (Pe)</td><td>पो (Po)</td><td>रा (Raa)</td><td>री (Ree)</td><td>राक्षसः</td></tr>
        <tr><td>१५</td><td>स्वाति</td><td>तुला</td><td>रू (Roo)</td><td>रे (Re)</td><td>रो (Ro)</td><td>ता (Taa)</td><td>देवः</td></tr>
        <tr><td>१६</td><td>विशाखा</td><td>तुला (१–२), वृश्चिक (३–४)</td><td>ती (Tee)</td><td>तू (Too)</td><td>ते (Te)</td><td>तो (To)</td><td>राक्षसः</td></tr>
        <tr><td>१७</td><td>अनुराधा</td><td>वृश्चिक</td><td>ना (Naa)</td><td>नी (Nee)</td><td>नू (Noo)</td><td>ने (Ne)</td><td>देवः</td></tr>
        <tr><td>१८</td><td>ज्येष्ठा</td><td>वृश्चिक</td><td>नो (No)</td><td>या (Yaa)</td><td>यी (Yee)</td><td>यू (Yoo)</td><td>राक्षसः</td></tr>
        <tr><td>१९</td><td>मूल</td><td>धनु</td><td>ये (Ye)</td><td>यो (Yo)</td><td>भा (Bhaa)</td><td>भी (Bhee)</td><td>राक्षसः</td></tr>
        <tr><td>२०</td><td>पूर्वाषाढा</td><td>धनु</td><td>भू (Bhoo)</td><td>धा (Dhaa)</td><td>फा (Phaa)</td><td>ढ (Dha)</td><td>नरः</td></tr>
        <tr><td>२१</td><td>उत्तराषाढा</td><td>धनु (१–२), मकर (३–४)</td><td>भे (Bhe)</td><td>भो (Bho)</td><td>जा (Jaa)</td><td>जी (Jee)</td><td>नरः</td></tr>
        <tr><td>२२</td><td>अभिजित्</td><td>मकर</td><td>जु (Ju)</td><td>जे (Je)</td><td>जो (Jo)</td><td>ख (Kha)</td><td>नरः / देवः</td></tr>
        <tr><td>२३</td><td>श्रवण</td><td>मकर</td><td>खी (Khee)</td><td>खू (Khoo)</td><td>खे (Khe)</td><td>खो (Kho)</td><td>देवः</td></tr>
        <tr><td>२४</td><td>धनिष्ठा</td><td>मकर (१–२), कुम्भ (३–४)</td><td>गा (Gaa)</td><td>गी (Gee)</td><td>गु (Gu)</td><td>गे (Ge)</td><td>राक्षसः</td></tr>
        <tr><td>२५</td><td>शतभिषा</td><td>कुम्भ</td><td>गो (Go)</td><td>सा (Saa)</td><td>सी (See)</td><td>सू (Soo)</td><td>राक्षसः</td></tr>
        <tr><td>२६</td><td>पूर्वाभाद्रपद</td><td>कुम्भ (१–२), मीन (३–४)</td><td>से (Se)</td><td>सो (So)</td><td>दा (Daa)</td><td>दी (Dee)</td><td>नरः</td></tr>
        <tr><td>२७</td><td>उत्तराभाद्रपद</td><td>मीन</td><td>दू (Doo)</td><td>थ (Tha)</td><td>झ (Jha)</td><td>ञ (Yna)</td><td>नरः</td></tr>
        <tr><td>२८</td><td>रेवती</td><td>मीन</td><td>दे (De)</td><td>दो (Do)</td><td>च (Cha)</td><td>ची (Chee)</td><td>देवः</td></tr>
      </tbody>
    </table>
  </div>
</div>

<div class="card">
  <h2>महत्त्वपूर्ण कुराहरू</h2>
  <ul class="plain">
    <li>९ वटा नक्षत्र दुई राशि छोइन्छन् — कृत्तिका, मृगशिरा, पुनर्वसु, उत्तराफाल्गुनी, चित्रा, विशाखा, उत्तराषाढा, धनिष्ठा र पूर्वाभाद्रपद। यसैले तालिकामा पद अनुसार राशि दुईवटा लेखिएको छ।</li>
    <li>पदको अक्षर पारिवारिक नामसँग नमिल्दा त्यसै नक्षत्रको छिमेकी पद वा नक्षत्रस्वामीको बीज अक्षर लिने चलन छ — अन्तिम रूपमा कुलगुरु वा पण्डितबाट सल्लाह लिनु उत्तम।</li>
    <li>केही गुरुकुल र क्षेत्रीय परम्परामा अलिकति फरक अक्षर सूची हुन सक्छ।</li>
    <li><strong>गण</strong> नक्षत्रको प्रकृति हो — देवः, नरः र राक्षसः। यो मुख्यतया विवाह वा गुण मिलाउँदा (कुण्डली मिलान) हेरिन्छ।</li>
    <li><strong>अभिजित्</strong> परम्परागत रूपमा २८ औँ नक्षत्र हो — केही गणनामा यसलाई गणनाबाहिर राखिन्छ, तर यहाँ यसको स्थान राखिएको छ।</li>
    <li>नामकरण अभिजित मुहूर्त वा शुभ तिथिमा गर्ने चलन छ।</li>
  </ul>
</div>

<?php require __DIR__ . '/../config/includes/footer.php'; ?>
