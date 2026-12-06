@extends('layouts.app', ['title' => 'Products'])

@section('content')
  <div class="plans-section">
    <!-- 共通対象設備ブロック -->
    <div class="common-scope-box">
      <div class="common-scope-header">
        <span class="common-scope-badge">プラン共通</span>
        <span class="common-scope-title">全プランで修理サポート対象となる基本設備</span>
      </div>
      <ul class="common-scope-list">
        <li>コンセント</li>
        <li>スイッチ</li>
        <li>ヒューズ</li>
        <li>ヒューズボックス</li>
        <li>分電盤</li>
        <li>漏電ブレーカー／安全ブレーカー</li>
        <li>宅内電気配線</li>
        <li>敷地内電気配線</li>
      </ul>
    </div>

    <!-- スマホ用スクロール促しガイド -->
    <div class="scroll-guide-banner" aria-hidden="true">
      <span>← 右へスクロールして各プランを比較</span>
      <span>→</span>
    </div>

    <!-- 横スクロール可能な比較テーブル -->
    <div id="scroll-wrap-b" class="cmp-table-wrap" role="region" aria-label="料金プラン比較表（横スクロール）" tabindex="0">
      <table class="cmp-table">
        <caption class="visually-hidden">エコノミープラン、ベーシックプラン、ワイドプランの追加対象設備と料金比較（横スクロール表）</caption>
        <colgroup>
          <col class="col-label">
          <col class="col-plan">
          <col class="col-plan">
          <col class="col-plan">
        </colgroup>
        <thead>
          <tr>
            <th class="corner-cell" scope="col"><span class="visually-hidden">比較項目</span></th>
            <th scope="col">
              <div class="cmp-lead-bubble">標準的な電気設備の<br>故障トラブルに<br>備える</div>
              <div class="cmp-plan-title">エコノミープラン</div>
            </th>
            <th scope="col" class="is-rec">
              <div class="cmp-lead-bubble">
                <span class="cmp-rec-badge">おすすめ！</span>
                家庭用エアコンの<br>故障トラブルにも<br>備える
              </div>
              <div class="cmp-plan-title">ベーシックプラン</div>
            </th>
            <th scope="col">
              <div class="cmp-lead-bubble">さらに家庭用冷蔵庫の<br>故障トラブルをはじめ<br>幅広く備える</div>
              <div class="cmp-plan-title">ワイドプラン</div>
            </th>
          </tr>
        </thead>
        <tbody>
          <!-- 追加対象設備行 -->
          <tr>
            <th scope="row" class="row-head">追加対象<br>設備</th>
            <td>
              <div class="cmp-cell-box">
                <span class="base-only-text">共通設備のみ<br>（追加機器なし）</span>
              </div>
            </td>
            <td class="is-rec">
              <div class="cmp-cell-box">
                <ul class="extra-scope-list">
                  <li><span class="plus-mark" aria-hidden="true">+</span><span>家庭用エアコン</span></li>
                </ul>
              </div>
            </td>
            <td>
              <div class="cmp-cell-box">
                <ul class="extra-scope-list">
                  <li><span class="plus-mark" aria-hidden="true">+</span><span>家庭用エアコン</span></li>
                  <li><span class="plus-mark" aria-hidden="true">+</span><span>家庭用冷蔵庫</span></li>
                  <li><span class="plus-mark" aria-hidden="true">+</span><span>IHコンロ</span></li>
                </ul>
              </div>
            </td>
          </tr>

          <!-- 一括払行 -->
          <tr>
            <th scope="row" class="row-head">
              <span class="save-pill">一括払いが<br>おトク</span>
            </th>
            <td>
              <div class="cmp-cell-box">
                <span class="pay-label">一括払</span>
                <strong class="price-val">7,080<small>円/年</small></strong>
                <span class="price-monthly">1か月あたり590円</span>
              </div>
            </td>
            <td class="is-rec">
              <div class="cmp-cell-box">
                <span class="pay-label">一括払</span>
                <strong class="price-val">14,520<small>円/年</small></strong>
                <span class="price-monthly">1か月あたり1,210円</span>
              </div>
            </td>
            <td>
              <div class="cmp-cell-box">
                <span class="pay-label">一括払</span>
                <strong class="price-val">17,880<small>円/年</small></strong>
                <span class="price-monthly">1か月あたり1,490円</span>
              </div>
            </td>
          </tr>

          <!-- 分割払＋CTA行 -->
          <tr>
            <th scope="row" class="row-head">サービス<br>利用料金</th>
            <td>
              <div class="cmp-cell-box">
                <span class="pay-label">分割払（12回）</span>
                <strong class="price-val">620<small>円/月</small></strong>
                <a href="#plan-economy" class="cta-btn">
                  <span>詳しく見る</span>
                  <span aria-hidden="true">→</span>
                </a>
              </div>
            </td>
            <td class="is-rec">
              <div class="cmp-cell-box">
                <span class="pay-label">分割払（12回）</span>
                <strong class="price-val">1,270<small>円/月</small></strong>
                <a href="#plan-basic" class="cta-btn">
                  <span>詳しく見る</span>
                  <span aria-hidden="true">→</span>
                </a>
              </div>
            </td>
            <td>
              <div class="cmp-cell-box">
                <span class="pay-label">分割払（12回）</span>
                <strong class="price-val">1,560<small>円/月</small></strong>
                <a href="#plan-wide" class="cta-btn">
                  <span>詳しく見る</span>
                  <span aria-hidden="true">→</span>
                </a>
              </div>
            </td>
          </tr>
        </tbody>
      </table>
    </div>

    <p class="footnote-txt">※ 金額はすべて税込表示です。</p>
  </div>
@endsection