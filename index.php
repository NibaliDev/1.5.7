<!DOCTYPE html>
<html lang="sv">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>ECET-Kalkylator (experimentell)</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="calculations">
        <div>
            <!-- Display -->
            <div type="text" id="math-display" placeholder="0" contenteditable="true" inputmode="none" spellcheck="false"></div>

            <div class="math-keyboard">

                <!-- ============================================================
                    GRUNDTANGENTBORD
                    ============================================================ -->
                <details class="math-section" open>
                    <summary>Grund</summary>

                    <!-- Rad 1: Avancerad analys & Konstanter -->
                    <div class="math-row">
                        <button class="m-key fn" data-val="x">x</button>
                        <button class="m-key fn" data-val="y">y</button>
                        <button class="m-key fn" data-val="z">z</button>
                        <button class="m-key fn" data-val="sqrt(">√</button>
                        <button class="m-key fn" data-val="^2">x²</button>
                        <button class="m-key fn" data-val="^">xⁿ</button>
                        <button class="m-key fn" data-val="π">π</button>
                        <button class="m-key fn" data-val="e">e</button>
                        <button class="m-key fn" data-val="ln(">ln</button>
                        <button class="m-key fn" data-val="log(">log</button>
                        <button class="m-key action" data-val="clear">CLEAR</button>
                    </div>

                    <!-- Rad 2: Trigonometri & Kalkyl -->
                    <div class="math-row">
                        <button class="m-key fn" data-val="sin(">sin</button>
                        <button class="m-key fn" data-val="cos(">cos</button>
                        <button class="m-key fn" data-val="tan(">tan</button>
                        <button class="m-key fn" data-val="∫">∫</button>
                        <button class="m-key fn" data-val="∂">∂</button>
                        <button class="m-key fn" data-val="Δ">Δ</button>
                        <button class="m-key fn" data-val="∞">∞</button>
                        <button class="m-key action" data-val="backspace">BACK</button>
                    </div>

                    <!-- Rad 3: Variabler & Siffror (7-9) & Parenteser -->
                    <div class="math-row">
                        <button class="m-key" data-val="7">7</button>
                        <button class="m-key" data-val="8">8</button>
                        <button class="m-key" data-val="9">9</button>
                        <button class="m-key op" data-val="/">÷</button>
                        <button class="m-key fn" data-val="(">(</button>
                        <button class="m-key fn" data-val=")">)</button>
                    </div>

                    <!-- Rad 4: Variabler & Siffror (4-6) & Operatorer -->
                    <div class="math-row">
                        <button class="m-key" data-val="4">4</button>
                        <button class="m-key" data-val="5">5</button>
                        <button class="m-key" data-val="6">6</button>
                        <button class="m-key op" data-val="*">×</button>
                        <button class="m-key op" data-val="=">=</button>
                        <button class="m-key op" data-val="≠">≠</button>
                    </div>

                    <!-- Rad 5: Variabler & Siffror (1-3) & Operatorer -->
                    <div class="math-row">
                        <button class="m-key" data-val="1">1</button>
                        <button class="m-key" data-val="2">2</button>
                        <button class="m-key" data-val="3">3</button>
                        <button class="m-key op" data-val="-">-</button>
                        <button class="m-key op" data-val="<">&lt;</button>
                        <button class="m-key op" data-val=">">&gt;</button>
                    </div>

                    <!-- Rad 6: Nolla, Decimal & Procent -->
                    <div class="math-row">
                        <button class="m-key fn" data-val="matrix(">MAT</button>
                        <button class="m-key" data-val="0">0</button>
                        <button class="m-key" data-val=".">.</button>
                        <button class="m-key op" data-val="%">%</button>
                        <button class="m-key op" data-val="+">+</button>
                        <button class="m-key op" data-val="±">±</button>
                        <button class="m-key enter" data-val="enter">ENTER</button>
                    </div>
                </details>

                <!-- ============================================================
                    POTENSER, RÖTTER & LOGARITMER
                    ============================================================ -->
                <details class="math-section">
                    <summary>Potenser, rötter &amp; logaritmer</summary>
                    <div class="math-row">
                        <button class="m-key fn" data-val="^3">x³</button>
                        <button class="m-key fn" data-val="^(-1)">x⁻¹</button>
                        <button class="m-key fn" data-val="^(1/2)">x^½</button>
                        <button class="m-key fn" data-val="cbrt(">∛</button>
                        <button class="m-key fn" data-val="nthRoot(">ⁿ√</button>
                        <button class="m-key fn" data-val="exp(">eˣ</button>
                        <button class="m-key fn" data-val="10^">10ˣ</button>
                        <button class="m-key fn" data-val="2^">2ˣ</button>
                    </div>
                    <div class="math-row">
                        <button class="m-key fn" data-val="log10(">log₁₀</button>
                        <button class="m-key fn" data-val="log2(">log₂</button>
                        <button class="m-key fn" data-val="logb(">logₐ</button>
                        <button class="m-key fn" data-val="expm1(">eˣ−1</button>
                        <button class="m-key fn" data-val="log1p(">ln(1+x)</button>
                        <button class="m-key fn" data-val="hypot(">hypot</button>
                        <button class="m-key op" data-val="E">×10ⁿ</button>
                    </div>
                </details>

                <!-- ============================================================
                    TRIGONOMETRI (utökad)
                    ============================================================ -->
                <details class="math-section">
                    <summary>Trigonometri</summary>
                    <div class="math-row">
                        <button class="m-key fn" data-val="asin(">sin⁻¹</button>
                        <button class="m-key fn" data-val="acos(">cos⁻¹</button>
                        <button class="m-key fn" data-val="atan(">tan⁻¹</button>
                        <button class="m-key fn" data-val="atan2(">atan2</button>
                        <button class="m-key fn" data-val="sec(">sec</button>
                        <button class="m-key fn" data-val="csc(">csc</button>
                        <button class="m-key fn" data-val="cot(">cot</button>
                    </div>
                    <div class="math-row">
                        <button class="m-key fn" data-val="asec(">sec⁻¹</button>
                        <button class="m-key fn" data-val="acsc(">csc⁻¹</button>
                        <button class="m-key fn" data-val="acot(">cot⁻¹</button>
                        <button class="m-key fn" data-val="°">°</button>
                        <button class="m-key fn" data-val="rad">rad</button>
                        <button class="m-key fn" data-val="toDeg(">→deg</button>
                        <button class="m-key fn" data-val="toRad(">→rad</button>
                    </div>
                </details>

                <!-- ============================================================
                    HYPERBOLISKA FUNKTIONER
                    ============================================================ -->
                <details class="math-section">
                    <summary>Hyperboliska</summary>
                    <div class="math-row">
                        <button class="m-key fn" data-val="sinh(">sinh</button>
                        <button class="m-key fn" data-val="cosh(">cosh</button>
                        <button class="m-key fn" data-val="tanh(">tanh</button>
                        <button class="m-key fn" data-val="sech(">sech</button>
                        <button class="m-key fn" data-val="csch(">csch</button>
                        <button class="m-key fn" data-val="coth(">coth</button>
                    </div>
                    <div class="math-row">
                        <button class="m-key fn" data-val="asinh(">sinh⁻¹</button>
                        <button class="m-key fn" data-val="acosh(">cosh⁻¹</button>
                        <button class="m-key fn" data-val="atanh(">tanh⁻¹</button>
                        <button class="m-key fn" data-val="asech(">sech⁻¹</button>
                        <button class="m-key fn" data-val="acsch(">csch⁻¹</button>
                        <button class="m-key fn" data-val="acoth(">coth⁻¹</button>
                    </div>
                </details>

                <!-- ============================================================
                    ANALYS / KALKYL
                    ============================================================ -->
                <details class="math-section">
                    <summary>Analys</summary>
                    <div class="math-row">
                        <button class="m-key fn" data-val="d/dx(">d/dx</button>
                        <button class="m-key fn" data-val="d²/dx²(">d²/dx²</button>
                        <button class="m-key fn" data-val="'">f′</button>
                        <button class="m-key fn" data-val="integrate(">∫ₐᵇ</button>
                        <button class="m-key fn" data-val="∬">∬</button>
                        <button class="m-key fn" data-val="∭">∭</button>
                        <button class="m-key fn" data-val="∮">∮</button>
                        <button class="m-key fn" data-val="dx">dx</button>
                    </div>
                    <div class="math-row">
                        <button class="m-key fn" data-val="lim(">lim</button>
                        <button class="m-key fn" data-val="sum(">Σ</button>
                        <button class="m-key fn" data-val="prod(">Π</button>
                        <button class="m-key fn" data-val="∇">∇</button>
                        <button class="m-key op" data-val="→">→</button>
                        <button class="m-key fn" data-val="taylor(">Taylor</button>
                        <button class="m-key fn" data-val="solve(">solve</button>
                        <button class="m-key fn" data-val="f(">f(x)</button>
                    </div>
                </details>

                <!-- ============================================================
                    AVRUNDNING, TALTEORI & KOMBINATORIK
                    ============================================================ -->
                <details class="math-section">
                    <summary>Tal, avrundning &amp; kombinatorik</summary>
                    <div class="math-row">
                        <button class="m-key fn" data-val="abs(">|x|</button>
                        <button class="m-key fn" data-val="floor(">⌊x⌋</button>
                        <button class="m-key fn" data-val="ceil(">⌈x⌉</button>
                        <button class="m-key fn" data-val="round(">round</button>
                        <button class="m-key fn" data-val="trunc(">trunc</button>
                        <button class="m-key fn" data-val="sign(">sgn</button>
                        <button class="m-key fn" data-val="frac(">{x}</button>
                    </div>
                    <div class="math-row">
                        <button class="m-key op" data-val=" mod ">mod</button>
                        <button class="m-key fn" data-val="gcd(">SGD</button>
                        <button class="m-key fn" data-val="lcm(">MGM</button>
                        <button class="m-key op" data-val="!">n!</button>
                        <button class="m-key fn" data-val="nCr(">nCr</button>
                        <button class="m-key fn" data-val="nPr(">nPr</button>
                        <button class="m-key fn" data-val="isPrime(">prim?</button>
                        <button class="m-key fn" data-val="factor(">faktor</button>
                    </div>
                    <div class="math-row">
                        <button class="m-key fn" data-val="toBin(">→BIN</button>
                        <button class="m-key fn" data-val="toOct(">→OCT</button>
                        <button class="m-key fn" data-val="toHex(">→HEX</button>
                        <button class="m-key fn" data-val="toFrac(">→a/b</button>
                        <button class="m-key op" data-val="‰">‰</button>
                        <button class="m-key fn" data-val="1/(">1/x</button>
                    </div>
                </details>

                <!-- ============================================================
                    STATISTIK & SANNOLIKHET
                    ============================================================ -->
                <details class="math-section">
                    <summary>Statistik &amp; sannolikhet</summary>
                    <div class="math-row">
                        <button class="m-key fn" data-val="mean(">x̄</button>
                        <button class="m-key fn" data-val="median(">median</button>
                        <button class="m-key fn" data-val="mode(">typv.</button>
                        <button class="m-key fn" data-val="std(">σ</button>
                        <button class="m-key fn" data-val="var(">σ²</button>
                        <button class="m-key fn" data-val="min(">min</button>
                        <button class="m-key fn" data-val="max(">max</button>
                    </div>
                    <div class="math-row">
                        <button class="m-key fn" data-val="P(">P( )</button>
                        <button class="m-key fn" data-val="E(">E( )</button>
                        <button class="m-key fn" data-val="normpdf(">N pdf</button>
                        <button class="m-key fn" data-val="normcdf(">N cdf</button>
                        <button class="m-key fn" data-val="binompdf(">Bin</button>
                        <button class="m-key fn" data-val="poisson(">Po</button>
                        <button class="m-key fn" data-val="rand(">rand</button>
                        <button class="m-key fn" data-val="randInt(">randInt</button>
                    </div>
                </details>

                <!-- ============================================================
                    LINJÄR ALGEBRA & VEKTORER
                    ============================================================ -->
                <details class="math-section">
                    <summary>Linjär algebra &amp; vektorer</summary>
                    <div class="math-row">
                        <button class="m-key fn" data-val="det(">det</button>
                        <button class="m-key fn" data-val="inv(">A⁻¹</button>
                        <button class="m-key fn" data-val="ᵀ">Aᵀ</button>
                        <button class="m-key fn" data-val="rank(">rank</button>
                        <button class="m-key fn" data-val="trace(">tr</button>
                        <button class="m-key fn" data-val="eig(">eig</button>
                        <button class="m-key fn" data-val="identity(">I</button>
                    </div>
                    <div class="math-row">
                        <button class="m-key fn" data-val="vec(">v⃗</button>
                        <button class="m-key op" data-val="·">·</button>
                        <button class="m-key op" data-val="⨯">⨯</button>
                        <button class="m-key fn" data-val="norm(">‖v‖</button>
                        <button class="m-key fn" data-val="[">[</button>
                        <button class="m-key fn" data-val="]">]</button>
                        <button class="m-key fn" data-val=",">,</button>
                        <button class="m-key fn" data-val=";">;</button>
                    </div>
                </details>

                <!-- ============================================================
                    KOMPLEXA TAL
                    ============================================================ -->
                <details class="math-section">
                    <summary>Komplexa tal</summary>
                    <div class="math-row">
                        <button class="m-key var" data-val="i">i</button>
                        <button class="m-key fn" data-val="Re(">Re</button>
                        <button class="m-key fn" data-val="Im(">Im</button>
                        <button class="m-key fn" data-val="conj(">z̄</button>
                        <button class="m-key fn" data-val="arg(">arg</button>
                        <button class="m-key fn" data-val="abs(">|z|</button>
                        <button class="m-key fn" data-val="polar(">→polär</button>
                        <button class="m-key fn" data-val="rect(">→rekt</button>
                    </div>
                </details>

                <!-- ============================================================
                    SPECIALFUNKTIONER
                    ============================================================ -->
                <details class="math-section">
                    <summary>Specialfunktioner</summary>
                    <div class="math-row">
                        <button class="m-key fn" data-val="gamma(">Γ</button>
                        <button class="m-key fn" data-val="beta(">B</button>
                        <button class="m-key fn" data-val="erf(">erf</button>
                        <button class="m-key fn" data-val="erfc(">erfc</button>
                        <button class="m-key fn" data-val="zeta(">ζ</button>
                        <button class="m-key fn" data-val="lambertW(">W</button>
                        <button class="m-key fn" data-val="besselJ(">Jₙ</button>
                    </div>
                </details>

                <!-- ============================================================
                    KONSTANTER
                    ============================================================ -->
                <details class="math-section">
                    <summary>Konstanter</summary>
                    <div class="math-row">
                        <button class="m-key fn" data-val="φ">φ</button>
                        <button class="m-key fn" data-val="τ">τ</button>
                        <button class="m-key fn" data-val="γ">γ</button>
                        <button class="m-key fn" data-val="√2">√2</button>
                        <button class="m-key fn" data-val="c">c</button>
                        <button class="m-key fn" data-val="g">g</button>
                        <button class="m-key fn" data-val="h">h</button>
                        <button class="m-key fn" data-val="G">G</button>
                    </div>
                </details>

                <!-- ============================================================
                    RELATIONER, MÄNGDLÄRA & LOGIK
                    ============================================================ -->
                <details class="math-section">
                    <summary>Relationer, mängder &amp; logik</summary>
                    <div class="math-row">
                        <button class="m-key op" data-val="≤">≤</button>
                        <button class="m-key op" data-val="≥">≥</button>
                        <button class="m-key op" data-val="≈">≈</button>
                        <button class="m-key op" data-val="≡">≡</button>
                        <button class="m-key op" data-val="∝">∝</button>
                        <button class="m-key op" data-val="≪">≪</button>
                        <button class="m-key op" data-val="≫">≫</button>
                        <button class="m-key op" data-val="⊥">⊥</button>
                    </div>
                    <div class="math-row">
                        <button class="m-key op" data-val="∈">∈</button>
                        <button class="m-key op" data-val="∉">∉</button>
                        <button class="m-key op" data-val="⊂">⊂</button>
                        <button class="m-key op" data-val="⊆">⊆</button>
                        <button class="m-key op" data-val="∪">∪</button>
                        <button class="m-key op" data-val="∩">∩</button>
                        <button class="m-key op" data-val="∖">∖</button>
                        <button class="m-key fn" data-val="∅">∅</button>
                    </div>
                    <div class="math-row">
                        <button class="m-key fn" data-val="ℕ">ℕ</button>
                        <button class="m-key fn" data-val="ℤ">ℤ</button>
                        <button class="m-key fn" data-val="ℚ">ℚ</button>
                        <button class="m-key fn" data-val="ℝ">ℝ</button>
                        <button class="m-key fn" data-val="ℂ">ℂ</button>
                        <button class="m-key fn" data-val="{">{</button>
                        <button class="m-key fn" data-val="}">}</button>
                        <button class="m-key fn" data-val="|">|</button>
                    </div>
                    <div class="math-row">
                        <button class="m-key op" data-val="∀">∀</button>
                        <button class="m-key op" data-val="∃">∃</button>
                        <button class="m-key op" data-val="¬">¬</button>
                        <button class="m-key op" data-val="∧">∧</button>
                        <button class="m-key op" data-val="∨">∨</button>
                        <button class="m-key op" data-val="⊕">⊕</button>
                        <button class="m-key op" data-val="⇒">⇒</button>
                        <button class="m-key op" data-val="⇔">⇔</button>
                    </div>
                </details>

                <!-- ============================================================
                    VARIABLER & GREKISKA BOKSTÄVER
                    ============================================================ -->
                <details class="math-section">
                    <summary>Variabler &amp; grekiska</summary>
                    <div class="math-row">
                        <button class="m-key var" data-val="a">a</button>
                        <button class="m-key var" data-val="b">b</button>
                        <button class="m-key var" data-val="n">n</button>
                        <button class="m-key var" data-val="k">k</button>
                        <button class="m-key var" data-val="t">t</button>
                        <button class="m-key var" data-val="r">r</button>
                        <button class="m-key var" data-val="A">A</button>
                        <button class="m-key var" data-val="B">B</button>
                    </div>
                    <div class="math-row">
                        <button class="m-key var" data-val="α">α</button>
                        <button class="m-key var" data-val="β">β</button>
                        <button class="m-key var" data-val="θ">θ</button>
                        <button class="m-key var" data-val="λ">λ</button>
                        <button class="m-key var" data-val="μ">μ</button>
                        <button class="m-key var" data-val="σ">σ</button>
                        <button class="m-key var" data-val="ω">ω</button>
                        <button class="m-key var" data-val="ρ">ρ</button>
                    </div>
                    <div class="math-row">
                        <button class="m-key var" data-val="δ">δ</button>
                        <button class="m-key var" data-val="ε">ε</button>
                        <button class="m-key var" data-val="η">η</button>
                        <button class="m-key var" data-val="κ">κ</button>
                        <button class="m-key var" data-val="ξ">ξ</button>
                        <button class="m-key var" data-val="ψ">ψ</button>
                        <button class="m-key var" data-val="Ω">Ω</button>
                        <button class="m-key var" data-val="Σ">Σ</button>
                    </div>
                </details>

            </div>
        </div>

        <div class="history">
            <h1>Historik</h1>
            <button id="clearLocalStorage" class="btn">Rensa minne</button>
            <div id="history"></div>
        </div>

    </div>


    <div class="tools">
        <div class="controls">
            <h1>Graf</h1>
            <button id="plotBtn" class="btn">Plot</button>
            <div id="plot"></div>
        </div>

        <?php require __DIR__ . '/components/_ai.php'; ?>
    </div>

    <div>
        <button id="clearHistoryBtn" class="btn red">Rensa historik</button>
    </div>

    

    
    
    <script src="https://unpkg.com"></script>
    <script src="https://unpkg.com/function-plot/dist/function-plot.js"></script> 
    <script src="https://cdn.jsdelivr.net/npm/mathjs@13/lib/browser/math.js"></script>
    <script type="module" src="script.js"></script>
    <script type="module" src="plot.js"></script>
</body>
</html>