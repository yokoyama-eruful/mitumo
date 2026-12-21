<main class="mx-auto flex-1 w-full bg-blue-50 text-black">
  @include('components.form-feedback')

  <form class="flex flex-col justify-center" id="estimateFormId"
    action="{{ route('estimate.save', ['id' => $estimate->id ?? 'new']) }}" onsubmit="return false;" method="POST">
    @csrf
    <div class="p-5">
      <div class="flex flex-wrap">
        <div class="w-1/2 px-2">
          <div class="estimate-title mt-0">
            <label class="p-3">取扱代理所情報</label>
          </div>
          <div class="estimate-input-box">
            <label class="estimate-label" for="company">
              取扱代理所名
            </label>
            <input class="estimate-input" id="company" name="company" wire:model="company" required>
          </div>

          <div class="estimate-input-box">
            <label class="estimate-label" for="address">住所
            </label>
            <input class="estimate-input" id="address" name="address" wire:model="address" required>
          </div>
          <div class="estimate-input-box">
            <label class="estimate-label" for="phone_number">電話番号
            </label>
            <input class="estimate-input" id="phone_number" name="phone_number" wire:model="phoneNumber" required>
          </div>
          <div class="estimate-input-box">
            <label class="estimate-label" for="staff_name">担当者
            </label>
            <input class="estimate-input" id="staff_name" name="staff_name" wire:model="staffName" required>
          </div>
        </div>
        <div class="w-1/2 px-2">
          <div class="estimate-title mt-0">
            <label class="p-3">共済契約者情報</label>
          </div>
          <div class="estimate-input-box flex">
            <label class="estimate-label" for="certificate_number">証書番号
            </label>
            <input class="estimate-input" id="certificate_number" name="certificate_number"
              wire:model="certificateNumber" required>
            <button
              class="mx-2 h-8 whitespace-nowrap rounded bg-gray-700 px-2 text-[0.6rem] text-white hover:bg-gray-600 disabled:cursor-wait disabled:opacity-60 sm:text-base"
              type="button" wire:click="onClickCertificateNumber" wire:loading.attr="disabled"
              wire:target="onClickCertificateNumber">
              <span wire:loading.remove wire:target="onClickCertificateNumber">証書番号参照</span>
              <span wire:loading wire:target="onClickCertificateNumber">照会中...</span>
            </button>
          </div>
          <div class="estimate-input-box">
            <label class="estimate-label" for="contractee">ご契約者名
            </label>
            <input class="estimate-input" id="contractee" name="contractee" wire:model="contractee" required>
          </div>
          <div class="estimate-input-box">
            <label class="estimate-label" for="location">所在地
            </label>
            <input class="estimate-input" id="location" name="location" wire:model="location" required>
          </div>
        </div>
      </div>

      <div class="flex flex-wrap">
        <div class="w-1/2 px-2">
          <div class="estimate-title">
            <label class="p-3">共済の目的およびこれを収容する建物の構造・用法</label>
          </div>
          <div class="flex flex-row">
            <div class="estimate-input-box">
              <label class="estimate-label" for="floor_area">延床面積</label>
              <input class="estimate-input text-right" id="floor_area" name="floor_area" type="text"
                wire:model="floorArea"wire:change="onChangeAssessItem">
              <span class="unit-display">m²</span>
            </div>
            <div class="estimate-input-box">
              <label class="estimate-label" for="exclusive_area">専有面積</label>
              <input class="estimate-input text-right" id="exclusive_area" name="exclusive_area" type="text"
                wire:model="exclusiveArea"wire:change="onChangeAssessItem">
              <span class="unit-display">m²</span>
            </div>
          </div>
          <div class="flex flex-row">
            <div class="estimate-input-box">
              <label class="estimate-label" for="structure">構造
                {{-- <div class="estimate-input-required">※必須</div> --}}
              </label>
              <select class="estimate-input" id="structure" name="structure" wire:model="structure" required>
                <option value="" hidden></option>
                @foreach ($structureList as $item)
                  <option value={{ $item }} @if ($item === $structure) selected @endif>
                    {{ $item }}</option>
                @endforeach
              </select>
            </div>
            <div class="estimate-input-box">
              <label class="estimate-label" for="other_structure">その他構造</label>
              <input class="estimate-input" id="other_structure" name="other_structure" wire:model="otherStructure">
              <!-- 任意・常時 -->
            </div>
          </div>
          <div class="flex flex-row">
            <div class="estimate-input-box">
              <label class="estimate-label" for="pillar">柱無時</label>
              <select class="estimate-input" id="pillar" name="pillar" wire:model="pillar">
                <option value="" hidden></option>
                @foreach ($pillarList as $item)
                  <option value={{ $item }} @if ($item === $pillar) selected @endif>
                    {{ $item }}</option>
                @endforeach
              </select>
              <!-- 任意・常時 -->
            </div>
            <div class="estimate-input-box">
              <label class="estimate-label" for="other_pillar">その他柱無時</label>
              <input class="estimate-input" id="other_pillar" name="other_pillar" wire:model="otherPillar">
              <!-- 任意・常時 -->
            </div>
          </div>
          <div class="flex flex-row">
            <div class="estimate-input-box">
              <label class="estimate-label" for="fire_resistance">耐火基準</label>
              <select class="estimate-input" id="fire_resistance" name="fire_resistance"
                wire:model="fireResistance">
                <option value="" hidden></option>
                @foreach ($fireResistanceList as $item)
                  <option value={{ $item }} @if ($item === $fireResistance) selected @endif>
                    {{ $item }}</option>
                @endforeach
              </select>
              <!-- 任意・常時 -->
            </div>
            <div class="estimate-input-box">
              <label class="estimate-label" for="other_fire_resistance">その他耐火基準</label>
              <input class="estimate-input" id="other_fire_resistance" name="other_fire_resistance"
                wire:model="otherFireResistance">
              <!-- 任意・常時 -->
            </div>
          </div>
          <div class="flex flex-row">
            <div class="estimate-input-box">
              <label class="estimate-label" for="usage">用法
                {{-- <div class="estimate-input-required">※必須</div> --}}
              </label>
              <select class="estimate-input" id="usage" name="usage" wire:model="usage" required>
                <option value="" hidden></option>
                @foreach ($usageList as $item)
                  <option value={{ $item }} @if ($item === $usage) selected @endif>
                    {{ $item }}</option>
                @endforeach
              </select>
            </div>
            <div class="estimate-input-box">
              <label class="estimate-label" for="other_usage">その他用法</label>
              <input class="estimate-input" id="other_usage" name="other_usage"
                wire:model="otherUsage"><!-- 任意・常時 -->
            </div>
          </div>
          <div class="flex flex-row">
            <div class="estimate-input-box">
              <label class="estimate-label" for="floor">階
              </label>
              <input class="estimate-input" id="floor" name="floor" wire:model="floor" required>
            </div>
            <div class="estimate-input-box">
              <label class="estimate-label" for="building">棟
              </label>
              <input class="estimate-input" id="building" name="building" wire:model="building" required>
            </div>
          </div>
          <div class="estimate-input-box">
            <label class="estimate-label" for="other">備考</label>
            <input class="estimate-input" id="other" name="other" wire:model="other">
            <!-- 任意・常時 -->
          </div>
          <div class="estimate-input-box">
            <label class="estimate-label" for="property_type">物件
              <div class="estimate-input-required">※必須</div>
            </label>
            <select class="estimate-input" id="property_type" name="property_type" wire:model="propertyType"
              wire:change="onChangePropertyType" required>
              <option value="" hidden>選択してください</option>
              @foreach ($propertyTypeList as $item)
                <option value={{ $item }} @if ($item === $propertyType) selected @endif>
                  {{ $item }}
                </option>
              @endforeach
            </select>
            <label class="estimate-label" for="rank">級別
              <div class="estimate-input-required">※必須</div>
            </label>
            <select class="estimate-input" id="rank" name="rank" wire:model="rank"
              wire:change="onChangeBaseRate" required>
              <option value="" hidden>選択してください</option>
              @foreach ($rankList as $item)
                <option value={{ $item }} @if ($item === $rank) selected @endif>
                  {{ $item }}
                </option>
              @endforeach
            </select>
          </div>
          @if (is_null($buildingInsurancePayout) || $buildingInsurancePayout == '')
            <div class="estimate-input-box">
              <label class="estimate-label" for="start_date">始期日
              </label>
              <input class="estimate-input text-right" id="start_date" name="start_date" type="month"
                placeholder="西暦を入力してください" wire:model="startDate" wire:change="onChangeBuildingAge" required>
            </div>
            <div class="estimate-input-box">
              <label class="estimate-label" for="building_year">建築年
              </label>
              <div class="estimate-input"></div>
              <select id="building_year" name="building_year_era" wire:change="onChangeBuildingAge"class="text-right"
                wire:model="buildingYearEra" required>
                <option value="西暦">西暦</option>
                <option value="令和">令和</option>
                <option value="平成">平成</option>
                <option value="昭和">昭和</option>
                <option value="大正">大正</option>
                <option value="明治">明治</option>
              </select>
              <input class="estimate-input w-20 text-right" id="building_year" name="building_year" placeholder=""
                wire:model="buildingYear" wire:change="onChangeBuildingAge" required>
              <span class="unit-display">年</span>
            </div>
            <div class="estimate-input-box">
              <label class="estimate-label" for="building_age">築年数
              </label>
              <input class="estimate-input text-right hover:bg-white focus:bg-white" id="building_age"
                name="building_age" wire:model="buildingAge"wire:change="onChangeAssessItem" required readonly>
              <span class="unit-display">年</span>
            </div>
          @else
            <div class="estimate-input-box">
              <label class="estimate-label" for="start_date">始期日
              </label>
              <input class="estimate-input text-right" id="start_date" name="start_date" type="month"
                placeholder="西暦を入力してください" wire:model="startDate" wire:change="onChangeBuildingAge" required>
            </div>
            <div class="estimate-input-box">
              <label class="estimate-label" for="building_year">建築年
              </label>
              <div class="estimate-input"></div>
              <select id="building_year" name="building_year_era" wire:change="onChangeBuildingAge"class="text-right"
                wire:model="buildingYearEra" required>
                <option value="西暦">西暦</option>
                <option value="令和">令和</option>
                <option value="平成">平成</option>
                <option value="昭和">昭和</option>
                <option value="大正">大正</option>
                <option value="明治">明治</option>
              </select>
              <input class="estimate-input w-20 text-right" id="building_year" name="building_year" placeholder=""
                wire:model="buildingYear" wire:change="onChangeBuildingAge" required>
              <span class="unit-display">年</span>
            </div>
            <div class="estimate-input-box">
              <label class="estimate-label" for="building_age">築年数
                <div class="estimate-input-required">※必須</div>
              </label>
              <input class="estimate-input text-right hover:bg-white focus:bg-white" id="building_age"
                name="building_age" wire:model="buildingAge" required readonly>
              <span class="unit-display">年</span>
            </div>
          @endif
        </div>

        <div class="w-1/2 px-2">
          <div class="estimate-title">
            <label class="p-3">払込方法・共済期間</label>
          </div>
          <div class="estimate-input-box">
            <label class="estimate-label" for="pay_method">払込方法
              <div class="estimate-input-required">※必須</div>
            </label>
            <select class="estimate-input text-right" id="pay_method" name="pay_method" wire:model="payMethod"
              wire:change="onChangeRecommend" required>
              <option value="" hidden>選択してください</option>
              @foreach ($payMethodList as $item)
                <option value={{ $item }} @if ($item === $rank) selected @endif>
                  {{ $item }}
                </option>
              @endforeach
            </select>
          </div>
          <div class="estimate-input-box mb-5 flex">
            <label class="estimate-label" for="insurance_year">共済期間
              <div class="estimate-input-required">※必須</div>
            </label>
            <div class="flex flex-row" class="estimate-input">
              @if (!empty($insuranceMonth) || !empty($insuranceDay))
                <div class="flex w-1/3 flex-row">
                  <input class="estimate-input bg-gray-300 text-right hover:bg-gray-300" id="insurance_year"
                    name="insurance_year" wire:model="insuranceYear" wire:change="onChangeRecommend" readonly>
                  <span class="unit-display">年</span>
                </div>
              @else
                <div class="flex w-1/3 flex-row">
                  <input class="estimate-input text-right" id="insurance_year" name="insurance_year"
                    wire:model="insuranceYear" wire:change="onChangeRecommend">
                  <span class="unit-display">年</span>
                </div>
              @endif
              @if (!empty($insuranceYear))
                <div class="flex w-1/3 flex-row">
                  <input class="estimate-input bg-gray-300 text-right hover:bg-gray-300" id="insurance_month"
                    name="insurance_month" wire:model="insuranceMonth" wire:change="onChangeInsuranceMonth" readonly>
                  <span class="unit-display sm:flex sm:w-16 sm:items-center sm:p-1">ヶ月</span>
                </div>
                <div class="flex w-1/3 flex-row">
                  <input class="estimate-input bg-gray-300 text-right hover:bg-gray-300" id="insurance_day"
                    name="insurance_day" wire:change="onChangeInsuranceDay" wire:model="insuranceDay" readonly>
                  <span class="unit-display">日</span>
                  <!-- 任意・常時 -->
                </div>
              @else
                <div class="flex w-1/3 flex-row">
                  <input class="estimate-input text-right" id="insurance_month" name="insurance_month"
                    wire:model="insuranceMonth" wire:change="onChangeInsuranceMonth">
                  <span class="unit-display sm:flex sm:w-16 sm:items-center sm:p-1">ヶ月</span>
                </div>
                <div class="flex w-1/3 flex-row">
                  <input class="estimate-input text-right" id="insurance_day" name="insurance_day"
                    wire:change="onChangeInsuranceDay" wire:model="insuranceDay">
                  <span class="unit-display">日</span>
                  <!-- 任意・常時 -->
                </div>
              @endif
            </div>
          </div>
          <!-- 変動のある項目 -->
          @if ($payMethod === '一時払' && $insuranceYear == 1)
            <div class="my-5">
              <div class="estimate-title">
                <label class="p-3">おすすめ契約期間指定（年数）</label>
              </div>
              <div class="estimate-input-box">
                <input class="estimate-input text-right" id="recommend1" name="recommend1" wire:model="recommend1"
                  wire:change="onChangeRecommend1">
                <span class="unit-display">年</span>
                <input class="estimate-input text-right" id="recommend2" name="recommend2" wire:model="recommend2"
                  wire:change="onChangeRecommend2">
                <span class="unit-display">年</span>
                <input class="estimate-input text-right" id="recommend3" name="recommend3" wire:model="recommend3"
                  wire:change="onChangeRecommend3">
                <span class="unit-display">年</span>
              </div>
            </div>
          @else
            <div class="my-5">
              <div class="estimate-title bg-gray-300">
                <label class="p-3">おすすめ契約期間指定（年数）</label>
              </div>
              <div class="estimate-input-box bg-gray-300">
                <div class="estimate-input text-right"></div>
                <span class="unit-display">年</span>
                <div class="estimate-input text-right"></div>
                <span class="unit-display">年</span>
                <div class="estimate-input text-right"></div>
                <span class="unit-display">年</span>
              </div>
            </div>
          @endif

          @if (in_array($propertyType, ['普通', '工場'], true) && $insuranceYear == 1)
            <div class="my-5">
              <div class="estimate-title">
                <label class="p-3">地震特約縮小支払割合指定</label>
              </div>
              <div class="estimate-input-box">
                <select class="estimate-input text-right" id="earthquake1" name="earthquake1"
                  wire:model="earthquake1">
                  <option value="15">
                    15
                  </option>
                  <option value="選択しない">
                    選択しない
                  </option>
                </select>
                <span class="unit-display">%</span>
                <select class="estimate-input text-right" id="earthquake2" name="earthquake2"
                  wire:model="earthquake2">
                  <option value="30">
                    30
                  </option>
                  <option value="選択しない">
                    選択しない
                  </option>
                </select>
                <span class="unit-display">%</span>
                <select class="estimate-input text-right" id="earthquake3" name="earthquake3"
                  wire:model="earthquake3">
                  <option value="50">
                    50
                  </option>
                  <option value="選択しない">
                    選択しない
                  </option>
                </select>
                <span class="unit-display">%</span>
              </div>
            </div>
          @else
            <div class="my-5">
              <div class="estimate-title bg-gray-300">
                <label class="p-3">地震特約縮小支払割合指定</label>
              </div>
              <div class="estimate-input-box bg-gray-300">
                <div class="estimate-input text-right"></div>
                <span class="unit-display">%</span>
                <div class="estimate-input text-right"></div>
                <span class="unit-display">%</span>
                <div class="estimate-input text-right"></div>
                <span class="unit-display">%</span>
              </div>
            </div>
          @endif
        </div>
      </div>

      <div class="flex flex-wrap">
        <div class="w-1/2 px-2">
          @if (in_array($propertyType, ['住宅', '普通'], true))
            <div class="estimate-title">
              <label class="p-3">料率・係数等</label>
            </div>
            <div class="estimate-input-box">
              <label class="estimate-label" for="building_base_rate">建物基本率
                @if (!empty($buildingInsurancePayout))
                  <div class="estimate-input-required">※必須</div>
                @endif
              </label>
              <input class="estimate-input" id="building_base_rate" name="building_base_rate"
                placeholder="物件が「住宅」か「普通」の時は、自動算出されます" wire:model="buildingBaseRate" readonly>
            </div>
            <div class="estimate-input-box">
              <label class="estimate-label" for="chattel_base_rate">動産基本率
                @if (
                    !empty($householdInsurancePayout) ||
                        !empty($facilityInsurancePayout) ||
                        !empty($otherFacilityInsurancePayout) ||
                        !empty($itemInsurancePayout) ||
                        !empty($otherItemInsurancePayout))
                  <div class="estimate-input-required">※必須</div>
                @endif
              </label>
              <input class="estimate-input" id="chattel_base_rate" name="chattel_base_rate"
                placeholder="物件が「住宅」か「普通」の時は、自動算出されます" wire:model="chattelBaseRate" readonly>
            </div>
          @endif
          @if ($propertyType == '工場')
            <div class="estimate-title">
              <label class="p-3">料率・係数等</label>
            </div>
            <div class="estimate-input-box w-auto">
              <label class="estimate-label h-auto">建物基本率
                <div class="estimate-input-required">※必須</div>
              </label>
              <div class="w-11/12">
                <div class="flex">
                  <label class="estimate-label"></label>
                  <button class="mx-2 rounded bg-gray-700 px-2 text-[0.6rem] text-white hover:bg-gray-600 sm:text-base"
                    type="button" wire:click="onOpenFactoryRateTable">コードを参照する</button>
                </div>
                <div class="estimate-input-box flex">
                  <label class="estimate-label" for="work_surcharge_code">作業工程コード</label>
                  <input class="estimate-input" id="factory_building_code" name="factory_building_code"
                    wire:model="factoryBuildingCode" wire:change="onChangeFactoryBuildingCode">
                </div>
                <div class="estimate-input-box flex">
                  <label class="estimate-label" for="">備考</label>
                  <div class="text-sm"></div>
                  <input class="estimate-input" wire:model="selectFactory">
                </div>
                <div class="flex">
                  <label class="estimate-label" for="building_base_rate">率</label>
                  <input class="estimate-input" id="building_base_rate" name="building_base_rate"
                    wire:model="buildingBaseRate" wire:change="onChangeFactoryBuildingRate">
                </div>
              </div>
            </div>
          @endif
          @if ($propertyType == '工場')
            <div class="estimate-input-box">
              <label class="estimate-label" for="chattel_base_rate">動産基本率
                <div class="estimate-input-required">※必須</div>
              </label>
              <input class="estimate-input" id="chattel_base_rate" name="chattel_base_rate" placeholder="自動算出されます"
                wire:model="chattelBaseRate" readonly>
            </div>
          @endif
          @if ($propertyType)
            <div class="estimate-input-box">
              <div class="estimate-label flex flex-row" for="chattel_surcharge">
                <label>損保９掛</label>
                <input class="ms-2 h-6 w-6 text-xl" name="is_sonpo_base_rate" type="checkbox" value="true"
                  wire:model.lazy="isSonpoBaseRate">
              </div>
              @if ($isSonpoBaseRate)
                <label class="estimate-label h-auto" for="sonpo_building_base_rate">
                  建物
                </label>
                <input class="estimate-input" id="sonpo_building_base_rate" name="sonpo_building_base_rate"
                  wire:model="sonpoBuildingBaseRate">

                <label class="estimate-label" for="sonpo_chattel_base_rate">
                  動産
                </label>
                <input class="estimate-input" id="sonpo_chattel_base_rate" name="sonpo_chattel_base_rate"
                  wire:model="sonpoChattelBaseRate">
              @endif
            </div>
          @endif
          @if ($propertyType == '工場')
            <div class="estimate-input-box">
              <label class="estimate-label" for="chattel_surcharge">動産割増
              </label>
              <input class="estimate-input" id="chattel_surcharge" name="chattel_surcharge"
                wire:model="chattelSurcharge">
            </div>
          @endif
          @if ($propertyType == '普通')
            <div class="estimate-input-box">
              <label class="estimate-label" for="chattel_surcharge_category">動産割増
              </label>
              <select class="estimate-input" id="chattel_surcharge_category" name="chattel_surcharge_category"
                wire:model="chattelSurchargeCategory">
                @foreach ($chattelSurchargeCategoryList as $item)
                  <option value="{{ $item }}" @if ($item === $chattelSurchargeCategory) selected @endif>
                    {{ $item }}</option>
                @endforeach
              </select>
            </div>
          @endif
          @if (in_array($propertyType, ['住宅', '普通', '工場'], true))
            <div class="estimate-input-box">
              <label class="estimate-label" for="actual_loss_factor">実損払係数
              </label>
              <input class="estimate-input" id="actual_loss_factor" name="actual_loss_factor"
                wire:model="actualLossFactor">
            </div>
          @endif
          @if ($propertyType == '工場')
            <div class="estimate-input-box">
              <label class="estimate-label" for="discount_fire_extinguisher">消火設備割引
              </label>
              <input class="estimate-input text-right" id="discount_fire_extinguisher"
                name="discount_fire_extinguisher" type="number" min="0" max="100"
                wire:model="discountFireExtinguisher">
              <span class="unit-display">%</span>
            </div>
            <div class="estimate-input-box">
              <label class="estimate-label" for="discount_security">セキュリティ割引
              </label>
              <input class="estimate-input text-right" id="discount_security" name="discount_security"
                type="number" min="0" max="100" wire:model="discountSecurity">
              <span class="unit-display">%</span>
            </div>
            <div class="estimate-input-box">
              <label class="estimate-label h-auto">リスク評価割引</label>
              <div class="w-11/12">
                <div class="estimate-input-box flex">
                  <label class="estimate-label" for="discount_risk_code"></label>
                  <button
                    class="mx-2 h-8 rounded bg-gray-700 px-2 text-[0.6rem] text-white hover:bg-gray-600 sm:text-base"
                    type="button" wire:click="onClickDiscountRiskTable">評価項目表を参照</button>
                  <input class="estimate-input" id="discount_risk_code" name="discount_risk_code"
                    wire:model="discountRiskCode" wire:change="onChangeDiscountRiskCode" hidden>
                </div>
                <div class="flex">
                  <label class="estimate-label" for="discount_risk_rate">割引率</label>
                  <input class="estimate-input text-right" id="discount_risk_rate" name="discount_risk_rate"
                    type="number" wire:model="discountRiskRate" wire:change="onChangeDiscountRiskRate"
                    min="0" max="40">
                  <span class="unit-display">%</span>
                </div>
              </div>
            </div>
          @elseif(in_array($propertyType, ['普通', '住宅'], true))
            <div class="estimate-input-box">
              <label class="estimate-label" for="discount_fire_extinguisher">消火設備割引
              </label>
              <input class="estimate-input text-right" id="discount_fire_extinguisher"
                name="discount_fire_extinguisher" type="number" min="0" max="100"
                wire:model="discountFireExtinguisher">
              <span class="unit-display">%</span>
            </div>
            <div class="estimate-input-box">
              <label class="estimate-label" for="discount_security">セキュリティ割引
              </label>
              <input class="estimate-input text-right" id="discount_security" name="discount_security"
                type="number" min="0" max="100" wire:model="discountSecurity">
              <span class="unit-display">%</span>
            </div>
            <div class="estimate-input-box">
              <label class="estimate-label" id="discount_public" for="discount_public">公有物件割引
              </label>
              <input class="estimate-input text-right" id="discount_public" name="discount_public" type="number"
                min="0" max="100" wire:model="discountPublic">
              <span class="unit-display">%</span>
            </div>
            <div class="estimate-input-box">
              <label class="estimate-label h-auto">リスク評価割引</label>
              <div class="w-11/12">
                <div class="estimate-input-box flex">
                  <label class="estimate-label" for="discount_risk_code"></label>
                  <button
                    class="mx-2 h-8 rounded bg-gray-700 px-2 text-[0.6rem] text-white hover:bg-gray-600 sm:text-base"
                    type="button" wire:click="onClickDiscountRiskTable">評価項目表を参照</button>
                  <input class="estimate-input" id="discount_risk_code" name="discount_risk_code"
                    wire:model="discountRiskCode" wire:change="onChangeDiscountRiskCode" hidden>
                </div>
                <div class="flex">
                  <label class="estimate-label" for="discount_risk_rate">割引率</label>
                  <input class="estimate-input text-right" id="discount_risk_rate" name="discount_risk_rate"
                    type="number" wire:model="discountRiskRate"wire:change="onChangeDiscountRiskRate" min="0"
                    max="100">
                  <span class="unit-display">%</span>
                </div>
              </div>
            </div>
          @else
            <div>
            </div>
          @endif
          @if (in_array($propertyType, ['普通', '工場', '住宅'], true))
            <div class="estimate-input-box">
              <label class="estimate-label" for="other_discount">その他割引
              </label>
              <input class="estimate-input text-right" id="other_discount" name="other_discount" type="number"
                wire:model="otherDiscount" min="0" max="100">
              <span class="unit-display">%</span>
            </div>
          @endif
          @if (in_array($propertyType, ['普通'], true))
            <div class="estimate-input-box mt-5">
              <label class="estimate-label h-auto">職業割増</label>
              <div class="w-11/12">
                <div class="estimate-input-box flex">
                  <label class="estimate-label"></label>
                  <button class="mx-2 rounded bg-gray-700 px-2 text-[0.6rem] text-white hover:bg-gray-600 sm:text-base"
                    type="button" wire:click="onClickOpenOccupationalSurchargeTable">コードを参照する</button>
                </div>
                <div class="estimate-input-box flex">
                  <label class="estimate-label" for="occupational_surcharge_code">標準コード</label>
                  <input class="estimate-input" id="occupational_surcharge_code" name="occupational_surcharge_code"
                    wire:model="occupationalSurchargeCode" wire:change="onChangeOccupationalSurchargeCode">
                </div>
                <div class="estimate-input-box flex">
                  <label class="estimate-label" for="occupational_surcharge_item">選択項目</label>
                  <input class="estimate-input" name="occupational_surcharge_item"
                    wire:model="occupationalSurchargeItem" readonly>
                </div>
                <div class="flex">
                  <label class="estimate-label" for="occupational_surcharge_rate">率</label>
                  <input class="estimate-input" id="occupational_surcharge_rate" name="occupational_surcharge_rate"
                    wire:model="occupationalSurchargeRate" wire:change="onChangeOccupationalSurchargeRate">
                </div>
              </div>
            </div>
            <div class="flex flex-row">
              <label class="estimate-label h-auto">作業割増</label>
              <div class="w-11/12">
                <div class="estimate-input-box flex">
                  <label class="estimate-label" for=""></label>
                  <button class="mx-2 rounded bg-gray-700 px-2 text-[0.6rem] text-white hover:bg-gray-600 sm:text-base"
                    type="button" wire:click="onClickOpenWorkSurchargeTable">コードを参照する</button>
                </div>
                <div class="estimate-input-box flex">
                  <label class="estimate-label" for="work_surcharge_code">作業工程コード</label>
                  <input class="estimate-input" id="work_surcharge_code" name="work_surcharge_code"
                    wire:model="workSurchargeCode" wire:change="onChangeWorkSurchargeCode">
                </div>
                <div class="estimate-input-box flex">
                  <label class="estimate-label" for="work_surcharge_item">選択項目</label>
                  <input class="estimate-input" name="work_surcharge_item" wire:model="workSurchargeItem">
                </div>
                <div class="estimate-input-box flex">
                  <label class="estimate-label" for="work_surcharge_item">作業人数</label>
                  <select class="estimate-input" name="worker_count_class" wire:model="workerCountClass"
                    wire:change="onChangeWorkSurchargeCode">
                    <option value="">未入力</option>
                    <option value="1">5人未満</option>
                    <option value="2">50人未満</option>
                    <option value="3">50人以上</option>
                  </select>
                </div>
                <div class="flex">
                  <label class="estimate-label" for="work_surcharge_rate">率</label>
                  <input class="estimate-input" id="work_surcharge_rate" name="work_surcharge_rate"
                    wire:model="workSurchargeRate" wire:change="onChangeWorkSurchargeRate">
                </div>
              </div>
            </div>
          @endif
        </div>

        <div class="w-1/2 px-2">
          @if (in_array($propertyType, ['住宅', '普通', '工場'], true))
            <div class="estimate-title">
              <label class="p-3">共済金額</label>
            </div>
          @endif
          @if (in_array($propertyType, ['住宅', '普通', '工場'], true))
            <div class="estimate-input-box">
              <label class="estimate-label w-1/2" for="building_insurance_payout">建物</label>
              <input class="estimate-input w-1/2 text-right" id="building_insurance_payout"
                name="building_insurance_payout" wire:model="buildingInsurancePayout">
              <span class="unit-display sm:flex sm:w-16 sm:items-center sm:p-1">千円</span>

            </div>
          @endif
          @if (in_array($propertyType, ['住宅', '普通', '工場'], true))
            <div class="estimate-input-box">
              <label class="estimate-label w-1/2" for="household_insurance_payout">家財</label>
              <input class="estimate-input w-1/2 text-right" id="household_insurance_payout"
                name="household_insurance_payout" wire:model="householdInsurancePayout">
              <span class="unit-display sm:flex sm:w-16 sm:items-center sm:p-1">千円</span>
            </div>
          @endif
          @if (in_array($propertyType, ['普通', '工場'], true))
            <div class="estimate-input-box">
              <label class="estimate-label w-1/2" for="facility_insurance_payout">
                設備・什器等
              </label>
              <input class="estimate-input w-1/2 text-right" id="facility_insurance_payout"
                name="facility_insurance_payout" wire:model="facilityInsurancePayout">
              <span class="unit-display sm:flex sm:w-16 sm:items-center sm:p-1">千円</span>
            </div>
          @endif
          @if (in_array($propertyType, ['普通', '工場'], true))
            <div class="estimate-input-box">
              <label class="estimate-label w-1/2" for="other_facility_insurance_payout">その他設備
              </label>
              <input class="estimate-input w-1/2 text-right" id="other_facility_insurance_payout"
                name="other_facility_insurance_payout" wire:model="otherFacilityInsurancePayout">
              <span class="unit-display sm:flex sm:w-16 sm:items-center sm:p-1">千円</span>
            </div>
          @endif
          @if (in_array($propertyType, ['普通', '工場'], true))
            <div class="estimate-input-box">
              <label class="estimate-label w-1/2" for="item_insurance_payout">商品・製品等</label>
              <input class="estimate-input w-1/2 text-right" id="item_insurance_payout" name="item_insurance_payout"
                wire:model="itemInsurancePayout">
              <span class="unit-display sm:flex sm:w-16 sm:items-center sm:p-1">千円</span>
            </div>
          @endif
          @if (in_array($propertyType, ['普通', '工場'], true))
            <div class="estimate-input-box">
              <label class="estimate-label w-1/2" for="other_item_insurance_payout">その他商品</label>
              <input class="estimate-input w-1/2 text-right" id="other_item_insurance_payout"
                name="other_item_insurance_payout" wire:model="otherItemInsurancePayout">
              <span class="unit-display sm:flex sm:w-16 sm:items-center sm:p-1">千円</span>
            </div>
          @endif

          @if ($estimate->id)
            <div class="estimate-title">
              <label class="p-3">評価</label>
            </div>
            <div class="estimate-input-box">
              <label class="estimate-label" for="assess_item">評価項目</label>
              <select class="estimate-input" id="assess_item" name="assess_item" wire:model="assessItem"
                wire:change="onChangeAssessItem">
                <option value="" hidden>選択してください</option>
                @foreach ($assessItemList as $item)
                  <option value="{{ $item }}" @if ($item === $assessItem) selected @endif>
                    {{ $item }}</option>
                @endforeach
              </select>
            </div>
          @else
            <div class="estimate-input-box bg-rose-400 p-2 text-lg text-white">
              評価機能は、見積もり情報を保存することで利用できます。
            </div>
          @endif
          @if (in_array(
                  $assessItem,
                  ['通常(延床面積)', '通常(専有面積)', 'ピロティー付', '太陽光付', '分譲マンション', '年次取得'],
                  true))
            <div class="estimate-input-box">
              <label class="estimate-label" for="assess_usage">用途
                <div class="estimate-input-required">※必須</div>
              </label>

              <select class="estimate-input" id="assess_usage" name="assess_usage" wire:model="assessUsage"
                wire:change="onChangeAssessItem">
                <option value="" hidden>選択してください</option>
                @foreach ($assessUsageList as $item)
                  <option value="{{ $item }}" @if ($item === $assessUsage) selected @endif>
                    {{ $item }}</option>
                @endforeach
              </select>
            </div>
          @endif
          @if (in_array(
                  $assessItem,
                  ['通常(延床面積)', '通常(専有面積)', 'ピロティー付', '太陽光付', '分譲マンション', '年次取得'],
                  true))
            <div class="estimate-input-box">
              <label class="estimate-label" for="assess_structure">構造
                <div class="estimate-input-required">※必須</div>
              </label>
              <select class="estimate-input" id="assess_structure" name="assess_structure"
                wire:model="assessStructure" wire:change="onChangeAssessItem">
                <option value="" hidden>選択してください</option>
                @foreach ($assessStructureList as $item)
                  <option value="{{ $item }}" @if ($item === $assessStructure) selected @endif>
                    {{ $item }}</option>
                @endforeach
              </select>
            </div>
          @endif
          @if (in_array($assessItem, ['ピロティー付'], true))
            <div class="estimate-input-box">
              <label class="estimate-label sm:text-[0.6rem]" for="piloti_floor_area">ピロティーの延床面積
                <div class="estimate-input-required">※必須</div>
              </label>
              <input class="estimate-input" id="piloti_floor_area" name="piloti_floor_area"
                wire:model="pilotiFloorArea" wire:change="onChangeAssessItem">
              <span class="unit-display">m²</span>
            </div>
          @endif
          @if (in_array($assessItem, ['大規模改装'], true))
            <div class="estimate-input-box">
              <label class="estimate-label sm:text-[0.6rem]" for="replacement_price">従来建物の再調達価格
                <div class="estimate-input-required">※必須</div>
              </label>
              <input class="estimate-input text-right" id="replacement_price"
                value="{{ $replacementPrice }}" wire:ignore data-comma-format data-model="replacementPrice"
                data-name="replacement_price" data-recalculate="true">
              <input type="hidden" name="replacement_price" value="{{ $replacementPrice }}">
              <span class="unit-display">円</span>
            </div>
          @endif
          @if (in_array($assessItem, ['大規模改装'], true))
            <div class="estimate-input-box">
              <label class="estimate-label" for="renovation_cost">改装費用
                <div class="estimate-input-required">※必須</div>
              </label>
              <input class="estimate-input text-right" id="renovation_cost"
                value="{{ $renovationCost }}" wire:ignore data-comma-format data-model="renovationCost"
                data-name="renovation_cost" data-recalculate="true">
              <input type="hidden" name="renovation_cost" value="{{ $renovationCost }}">
              <span class="unit-display">円</span>
            </div>
          @endif
          @if (in_array($assessItem, ['大規模改装'], true))
            <div class="estimate-input-box">
              <label class="estimate-label sm:text-[0.6rem]" for="conventional_age">従来建物の築年
                <div class="estimate-input-required">※必須</div>
              </label>
              <input class="estimate-input text-right" id="conventional_age" name="conventional_age"
                wire:model="conventionalAge" wire:change="onChangeAssessItem">
              <span class="unit-display">年</span>
            </div>
          @endif
          @if (in_array($assessItem, ['大規模改装'], true))
            <div class="estimate-input-box">
              <label class="estimate-label sm:text-[0.6rem]" for="depreciation_rate">従来建物の償却率
                <div class="estimate-input-required">※必須</div>
              </label>
              <input class="estimate-input text-right" id="depreciation_rate" name="depreciation_rate"
                wire:model="depreciationRate" wire:change="onChangeAssessItem">
              <span class="unit-display">%</span>
            </div>
          @endif
          @if (in_array($assessItem, ['大規模改装'], true))
            <div class="estimate-input-box">
              <label class="estimate-label sm:text-[0.6rem]" for="renovation_age">改装部分の築年
                <div class="estimate-input-required">※必須</div>
              </label>
              <input class="estimate-input text-right" id="renovation_age" name="renovation_age"
                wire:model="renovationAge" wire:change="onChangeAssessItem">
              <span class="unit-display">年</span>
            </div>
          @endif
          @if (in_array($assessItem, ['大規模改装'], true))
            <div class="estimate-input-box">
              <label class="estimate-label sm:text-[0.6rem]" for="renovation_depreciation_rate">改装部分の償却率
                <div class="estimate-input-required">※必須</div>
              </label>
              <input class="estimate-input text-right" id="renovation_depreciation_rate"
                name="renovation_depreciation_rate" wire:model="renovationDepreciationRate"
                wire:change="onChangeAssessItem">
              <span class="unit-display">%</span>
            </div>
          @endif
          @if (in_array($assessItem, ['太陽光付'], true))
            <div class="estimate-input-box">
              <label class="estimate-label" for="installation_date">設置日
                <div class="estimate-input-required">※必須</div>
              </label>
              <input class="estimate-input" id="installation_date" name="installation_date" type="date"
                wire:model="installationDate" wire:change="onChangeAssessItem">
            </div>
          @endif
          @if (in_array($assessItem, ['太陽光付'], true))
            <div class="estimate-input-box">
              <label class="estimate-label" for="installation_cost">設置金額
                <div class="estimate-input-required">※必須</div>
              </label>
              <input class="estimate-input" id="installation_cost"
                value="{{ $installationCost }}" wire:ignore data-comma-format data-model="installationCost"
                data-name="installation_cost" data-recalculate="true">
              <input type="hidden" name="installation_cost" value="{{ $installationCost }}">
              <span class="unit-display sm:flex sm:w-16 sm:items-center sm:p-1">千円</span>
            </div>
          @endif
          @if (in_array($assessItem, ['年次取得'], true))
            <div class="estimate-input-box">
              <label class="estimate-label" for="annual_price">取得価額
                <div class="estimate-input-required">※必須</div>
              </label>
              <input class="estimate-input text-right" id="annual_price"
                value="{{ $annualPrice }}" wire:ignore data-comma-format data-model="annualPrice"
                data-name="annual_price">
              <input type="hidden" name="annual_price" value="{{ $annualPrice }}">
              <span class="unit-display sm:flex sm:w-16 sm:items-center sm:p-1">千円</span>
            </div>
          @endif
          @if (in_array(
                  $assessItem,
                  ['通常(延床面積)', '通常(専有面積)', 'ピロティー付', '太陽光付', '分譲マンション', '年次取得', '大規模改装'],
                  true))
            <div class="estimate-input-box mb-5">
              <label class="estimate-label" for="remarks">備考
                <div class="estimate-input-required"></div>
              </label>
              <input class="estimate-input text-right" id="remarks" name="remarks" wire:model="remarks"
                wire:change="onChangeAssessItem">
            </div>

            <fieldset class="mb-5">
              <legend class="mb-2 text-sm font-bold text-[#333]">評価基準</legend>
              <div @class([
                  'grid max-w-xl grid-cols-1 gap-3',
                  'sm:grid-cols-2' => $assessItem !== '年次取得',
              ])>
                <label @class([
                    'flex w-full max-w-[280px] cursor-pointer items-center gap-3 rounded-xl border-2 px-4 py-3 transition-all',
                    'border-[#0077E6] bg-blue-50 shadow-sm' => $rateVersion === 'new',
                    'border-[#D9DEE5] bg-white hover:border-[#9CCBFA]' =>
                        $rateVersion !== 'new',
                ])>
                  <input
                    class="h-4 w-4 accent-[#0077E6] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0077E6]"
                    type="radio" name="rate_version" value="new" @checked($rateVersion === 'new')
                    wire:model.live="rateVersion">
                  <span class="flex-1">
                    <span class="block text-sm font-bold text-[#263445]">新評価基準</span>
                  </span>
                  @if ($rateVersion === 'new')
                    <span class="rounded-full bg-[#0077E6] px-2 py-1 text-xs font-bold text-white">選択中</span>
                  @endif
                </label>
                @if ($assessItem !== '年次取得')
                  <label @class([
                      'flex w-full max-w-[280px] cursor-pointer items-center gap-3 rounded-xl border-2 px-4 py-3 transition-all',
                      'border-[#0077E6] bg-blue-50 shadow-sm' => $rateVersion === 'old',
                      'border-[#D9DEE5] bg-white hover:border-[#9CCBFA]' =>
                          $rateVersion !== 'old',
                  ])>
                    <input
                      class="h-4 w-4 accent-[#0077E6] focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-[#0077E6]"
                      type="radio" name="rate_version" value="old" @checked($rateVersion === 'old')
                      wire:model.live="rateVersion">
                    <span class="flex-1">
                      <span class="block text-sm font-bold text-[#263445]">旧評価基準</span>
                    </span>
                    @if ($rateVersion === 'old')
                      <span class="rounded-full bg-[#0077E6] px-2 py-1 text-xs font-bold text-white">選択中</span>
                    @endif
                  </label>
                @endif
              </div>
            </fieldset>
          @endif

          <div class="flex flex-col justify-center">
            @if (in_array($assessItem, ['年次取得'], true))
              <div class="grid grid-rows-1">
                <div
                  wire:key="reprocure-rate-row-{{ $assessItem }}-{{ $rateVersion }}"
                  class="grid grid-cols-[96px_repeat(3,minmax(0,1fr))] items-center h-10 bg-[#0B1833] divide-x divide-x-[1px] divide-x-[#717171]">
                  <div class="h-full flex items-center justify-center text-white"></div>
                  <div class="h-full flex items-center justify-center text-white">
                    @if ($rateVersion === 'old')
                      <span class="font-bold">80%</span>
                      <input type="hidden" name="reprocure_rate" value="80">
                    @else
                      <button type="button" data-reprocure-step="-5"
                        class="bg-[#FFFFFF1A] h-[26px] w-[26px] rounded-full mr-2 hover:opacity-80"><i
                          class="fa-solid fa-angle-left"></i></button>
                      <input class="w-[50px] rounded bg-[#717171] border text-center" type="number" min="80"
                        max="120" step="1" name="reprocure_rate" value="{{ $reProcureRate }}"
                        wire:ignore data-reprocure-rate
                        aria-label="再調達率 (80〜120%)"><span class="pl-1">%</span>
                      <button type="button" data-reprocure-step="5"
                        class="bg-[#FFFFFF1A] h-[26px] w-[26px] rounded-full ml-2 hover:opacity-80"><i
                          class="fa-solid fa-angle-right"></i></button>
                    @endif
                  </div>
                  <div class="h-full flex items-center justify-center text-white">100%</div>
                  <div class="h-full flex items-center justify-center text-white">100%まるめ</div>
                </div>
                <div
                  class="grid grid-cols-[96px_repeat(3,minmax(0,1fr))] items-center h-10 divide-x divide-x-[1px] divide-x-[#717171]">
                  <div
                    class="h-full flex items-center justify-center text-white bg-[#4C566B] font-bold border-b border-b-[#717171]">
                    再調達価額
                  </div>
                  <div class="h-full flex items-center justify-center bg-white border-b border-b-[#E1E3E8]">
                    {{ $reProcure80 }}</div>
                  <div class="h-full flex items-center justify-center bg-white border-b border-b-[#E1E3E8]">
                    {{ $reProcure100 }}</div>
                  <div class="h-full flex items-center justify-center bg-white border-b border-b-[#E1E3E8]">
                    {{ $reProcure100round }}
                  </div>
                </div>
              </div>
            @endif
          </div>

          <div class="flex flex-col justify-center">
            @if (in_array($assessItem, ['通常(延床面積)', '通常(専有面積)', 'ピロティー付', '太陽光付', '分譲マンション'], true))
              <div class="grid grid-rows-4">
                <div
                  wire:key="reprocure-rate-row-{{ $assessItem }}-{{ $rateVersion }}"
                  class="grid grid-cols-[96px_repeat(3,minmax(0,1fr))] items-center h-10 bg-[#0B1833] divide-x divide-x-[1px] divide-x-[#717171]">
                  <div class="h-full flex items-center justify-center text-white">再調達率</div>
                  <div class="h-full flex items-center justify-center text-white">
                    @if ($rateVersion === 'old')
                      <span class="font-bold">80%</span>
                      <input type="hidden" name="reprocure_rate" value="80">
                    @else
                      <button type="button" data-reprocure-step="-5"
                        class="bg-[#FFFFFF1A] h-[26px] w-[26px] rounded-full mr-2 hover:opacity-80"><i
                          class="fa-solid fa-angle-left"></i></button>
                      <input class="w-[50px] rounded bg-[#717171] border text-center" type="number" min="80"
                        max="120" step="1" name="reprocure_rate" value="{{ $reProcureRate }}"
                        wire:ignore data-reprocure-rate
                        aria-label="再調達率 (80〜120%)"><span class="pl-1">%</span>
                      <button type="button" data-reprocure-step="5"
                        class="bg-[#FFFFFF1A] h-[26px] w-[26px] rounded-full ml-2 hover:opacity-80"><i
                          class="fa-solid fa-angle-right"></i></button>
                    @endif
                  </div>
                  <div class="h-full flex items-center justify-center text-white">100%</div>
                  <div class="h-full flex items-center justify-center text-white">100%まるめ</div>
                </div>
                <div
                  class="grid grid-cols-[96px_repeat(3,minmax(0,1fr))] items-center h-10 divide-x divide-x-[1px] divide-x-[#717171]">
                  <div
                    class="h-full flex items-center justify-center text-white bg-[#4C566B] font-bold border-b border-b-[#717171]">
                    {{ $assessStructure == 'プレハブ工法' ? '木質系' : 'A' }}
                  </div>
                  <div class="h-full flex items-center justify-center bg-white border-b border-b-[#E1E3E8]">
                    {{ $reProcureA80 }}</div>
                  <div class="h-full flex items-center justify-center bg-white border-b border-b-[#E1E3E8]">
                    {{ $reProcureA100 }}</div>
                  <div class="h-full flex items-center justify-center bg-white border-b border-b-[#E1E3E8]">
                    {{ $reProcureA100round }}
                  </div>
                </div>
                <div
                  class="grid grid-cols-[96px_repeat(3,minmax(0,1fr))] items-center h-10 divide-x divide-x-[1px] divide-x-[#717171]">
                  <div
                    class="h-full flex items-center justify-center text-white bg-[#4C566B] font-bold border-b border-b-[#717171]">
                    {{ $assessStructure == 'プレハブ工法' ? '鉄骨系' : 'B' }}
                  </div>
                  <div class="h-full flex items-center justify-center bg-white border-b border-b-[#E1E3E8]">
                    {{ $reProcureB80 }}</div>
                  <div class="h-full flex items-center justify-center bg-white border-b border-b-[#E1E3E8]">
                    {{ $reProcureB100 }}</div>
                  <div class="h-full flex items-center justify-center bg-white border-b border-b-[#E1E3E8]">
                    {{ $reProcureB100round }}
                  </div>
                </div>
                <div
                  class="grid grid-cols-[96px_repeat(3,minmax(0,1fr))] items-center h-10 divide-x divide-x-[1px] divide-x-[#717171]">
                  <div class="h-full flex items-center justify-center text-white bg-[#4C566B] font-bold">
                    {{ $assessStructure == 'プレハブ工法' ? 'RC系' : 'C' }}
                  </div>
                  <div class="h-full flex items-center justify-center bg-white border-b border-b-[#E1E3E8]">
                    {{ $reProcureC80 }}</div>
                  <div class="h-full flex items-center justify-center bg-white border-b border-b-[#E1E3E8]">
                    {{ $reProcureC100 }}</div>
                  <div class="h-full flex items-center justify-center bg-white border-b border-b-[#E1E3E8]">
                    {{ $reProcureC100round }}
                  </div>
                </div>
              </div>
            @endif
          </div>

          <div class="flex flex-col justify-center">
            @if (in_array($assessItem, ['大規模改装'], true))
              <div class="grid grid-rows-2">
                <div
                  class="grid grid-cols-[96px_repeat(2,minmax(0,1fr))] items-center h-10 bg-[#0B1833] divide-x divide-x-[1px] divide-x-[#717171]">
                  <div class="h-full flex items-center justify-center text-white"></div>
                  <div class="h-full flex items-center justify-center text-white">通常</div>
                  <div class="h-full flex items-center justify-center text-white">まるめ</div>
                </div>

                <div
                  class="grid grid-cols-[96px_repeat(2,minmax(0,1fr))] items-center h-10 divide-x divide-x-[1px] divide-x-[#717171]">
                  <div class="h-full flex items-center justify-center text-white bg-[#4C566B] font-bold">
                    時価額
                  </div>
                  <div class="h-full flex items-center justify-center bg-white">
                    {{ $currentMarketPrice }}</div>
                  <div class="h-full flex items-center justify-center bg-white">
                    {{ $currentMarketPriceRound }}</div>
                </div>
              </div>
            @endif
          </div>

          <div class="flex flex-col justify-center">
            @if (in_array(
                    $assessItem,
                    ['通常(延床面積)', '通常(専有面積)', 'ピロティー付', '太陽光付', '分譲マンション', '年次取得'],
                    true))
              <div class="grid grid-rows-4">
                <div
                  class="grid grid-cols-[96px_repeat(2,minmax(0,1fr))] items-center h-10 bg-[#0B1833] divide-x divide-x-[1px] divide-x-[#717171]">
                  <div class="h-full flex items-center justify-center text-white">時価額</div>
                  <div class="h-full flex items-center justify-center text-white">通常</div>
                  <div class="h-full flex items-center justify-center text-white">まるめ</div>
                </div>
                <div
                  class="grid grid-cols-[96px_repeat(2,minmax(0,1fr))] items-center h-10 divide-x divide-x-[1px] divide-x-[#717171]">
                  <div
                    class="h-full flex items-center justify-center text-white bg-[#4C566B] font-bold border-b border-b-[#717171]">
                    {{ $assessStructure == 'プレハブ工法' ? '木質系' : 'A' }}
                  </div>
                  <div class="h-full flex items-center justify-center bg-white border-b border-b-[#E1E3E8]">
                    {{ $currentMarketPriceA }}</div>
                  <div class="h-full flex items-center justify-center bg-white border-b border-b-[#E1E3E8]">
                    {{ $currentMarketPriceARound }}</div>
                </div>
                <div
                  class="grid grid-cols-[96px_repeat(2,minmax(0,1fr))] items-center h-10 divide-x divide-x-[1px] divide-x-[#717171]">
                  <div
                    class="h-full flex items-center justify-center text-white bg-[#4C566B] font-bold border-b border-b-[#717171]">
                    {{ $assessStructure == 'プレハブ工法' ? '鉄骨系' : 'B' }}
                  </div>
                  <div class="h-full flex items-center justify-center bg-white border-b border-b-[#E1E3E8]">
                    {{ $currentMarketPriceB }}</div>
                  <div class="h-full flex items-center justify-center bg-white border-b border-b-[#E1E3E8]">
                    {{ $currentMarketPriceBRound }}</div>
                </div>
                <div
                  class="grid grid-cols-[96px_repeat(2,minmax(0,1fr))] items-center h-10 divide-x divide-x-[1px] divide-x-[#717171]">
                  <div class="h-full flex items-center justify-center text-white bg-[#4C566B] font-bold">
                    {{ $assessStructure == 'プレハブ工法' ? 'RC系' : 'C' }}
                  </div>
                  <div class="h-full flex items-center justify-center bg-white border-b border-b-[#E1E3E8]">
                    {{ $currentMarketPriceC }}</div>
                  <div class="h-full flex items-center justify-center bg-white border-b border-b-[#E1E3E8]">
                    {{ $currentMarketPriceCRound }}</div>
                </div>
              </div>
            @endif
          </div>
        </div>
      </div>
      <div class="mx-auto max-w-6xl">
        <button
          class="group mt-5 flex w-full flex-col rounded-2xl border border-slate-200 bg-white p-4 text-left text-slate-800 shadow-sm transition duration-200 hover:-translate-y-1 hover:border-indigo-300 hover:shadow-xl focus-visible:outline-none focus-visible:ring-4 focus-visible:ring-indigo-200"
          name="save" type="button" onclick="submitForm(this)">
          <div class="flex items-center">
            <div
              class="mr-3 inline-flex h-11 w-11 flex-shrink-0 items-center justify-center rounded-xl bg-indigo-50 text-lg text-indigo-600 transition group-hover:bg-indigo-600 group-hover:text-white">
              <i class="fa-solid fa-floppy-disk"></i>
            </div>
            <div class="flex flex-col">
              <h2 class="text-lg font-semibold">保存</h2>
              <p class="text-sm leading-6 text-slate-500">入力された内容を保存します。保存したのちプレビューが可能になります</p>
            </div>
          </div>
        </button>

        @if ($estimate->id)
          <div class="grid grid-cols-1 items-start gap-4 sm:grid-cols-2 lg:grid-cols-3">
            <button
              class="group mt-5 flex min-w-0 w-full flex-col rounded-2xl border border-slate-200 bg-white p-4 text-left text-slate-800 shadow-sm transition duration-200 hover:-translate-y-1 hover:border-indigo-300 hover:shadow-xl focus-visible:outline-none focus-visible:ring-4 focus-visible:ring-indigo-200"
              type="button" value="preview" onclick="submitForm(this)">
              <div class="flex items-center">
                <div
                  class="mr-3 inline-flex h-11 w-11 flex-shrink-0 items-center justify-center rounded-xl bg-indigo-50 text-lg text-indigo-600 transition group-hover:bg-indigo-600 group-hover:text-white">
                  <i class="fa-solid fa-file-lines"></i>
                </div>
                <div class="flex flex-col">
                  <div class="text-lg font-semibold">プレビュー</div>
                  <p class="text-sm leading-6 text-slate-500">入力した内容で見積書をプレビューする</p>
                </div>
              </div>
            </button>

            @if (in_array(
                    $assessItem,
                    ['通常(延床面積)', '通常(専有面積)', 'ピロティー付', '太陽光付', '分譲マンション', '年次取得', '大規模改装'],
                    true))
              <button
                class="group mt-5 flex min-w-0 w-full flex-col rounded-2xl border border-slate-200 bg-white p-4 text-left text-slate-800 shadow-sm transition duration-200 hover:-translate-y-1 hover:border-indigo-300 hover:shadow-xl focus-visible:outline-none focus-visible:ring-4 focus-visible:ring-indigo-200"
                type="button" value="assessSheet" onclick="submitForm(this)">
                <div class="flex items-center">
                  <div
                    class="mr-3 inline-flex h-11 w-11 flex-shrink-0 items-center justify-center rounded-xl bg-indigo-50 text-lg text-indigo-600 transition group-hover:bg-indigo-600 group-hover:text-white">
                    <i class="fa-solid fa-ranking-star"></i>
                  </div>
                  <div class="flex flex-col">
                    <div class="text-lg font-semibold">評価シートダウンロード</div>
                    <p class="text-sm leading-6 text-slate-500">評価シートを選択する画面に移動します</p>
                  </div>
                </div>
              </button>
            @endif

            <button
              class="group mt-5 flex min-w-0 w-full flex-col rounded-2xl border border-slate-200 bg-white p-4 text-left text-slate-800 shadow-sm transition duration-200 hover:-translate-y-1 hover:border-indigo-300 hover:shadow-xl focus-visible:outline-none focus-visible:ring-4 focus-visible:ring-indigo-200"
              type="button" value="download" onclick="submitForm(this)">
              <div class="flex items-center">
                <div
                  class="mr-3 inline-flex h-11 w-11 flex-shrink-0 items-center justify-center rounded-xl bg-indigo-50 text-lg text-indigo-600 transition group-hover:bg-indigo-600 group-hover:text-white">
                  <i class="fa-solid fa-download"></i>
                </div>
                <div class="flex flex-col">
                  <div class="text-lg font-semibold">見積書ダウンロード</div>
                  <p class="text-sm leading-6 text-slate-500">見積書を選択する画面に移動します</p>
                </div>
              </div>
            </button>
          </div>
        @endif
      </div>
    </div>
  </form>
  @if ($isViewFactoryRateTable)
    @include('estimate.livewire.factory-rate-table')
  @endif
  @if ($isViewOccupationalTable)
    @include('estimate.livewire.occupational-table')
  @endif

  @if ($isViewWorkTable)
    @include('estimate.livewire.work-table')
  @endif
  @if ($isViewDiscountRiskTable)
    @include('estimate.livewire.discount-risk-table')
  @endif

  <div wire:loading.flex wire:target="onClickCertificateNumber"
    class="fixed inset-0 z-40 items-center justify-center bg-slate-950/40 p-4 backdrop-blur-sm" role="status"
    aria-live="polite">
    <div class="flex w-full max-w-sm items-center gap-4 rounded-2xl bg-white p-5 shadow-2xl shadow-slate-950/20">
      <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-xl bg-blue-50 text-blue-600">
        <svg class="h-6 w-6 animate-spin" viewBox="0 0 24 24" fill="none" aria-hidden="true">
          <circle class="opacity-25" cx="12" cy="12" r="9" stroke="currentColor"
            stroke-width="3"></circle>
          <path class="opacity-90" fill="currentColor" d="M12 3a9 9 0 0 1 9 9h-3a6 6 0 0 0-6-6V3Z"></path>
        </svg>
      </span>
      <div>
        <p class="font-semibold text-slate-900">証書番号を照会しています</p>
        <p class="mt-1 text-sm text-slate-500">しばらくお待ちください</p>
      </div>
    </div>
  </div>

  <script>
    document.addEventListener('DOMContentLoaded', function() {
      Livewire.on('disableScroll', function() {
        document.documentElement.style.overflow = 'hidden';
        document.body.style.overflow = 'hidden';
      });
      Livewire.on('enableScroll', function() {
        document.documentElement.style.overflow = 'auto';
        document.body.style.overflow = 'auto';
      });

    });
  </script>

  <script>
    function submitForm(button) {
      const submitInput = document.createElement("input");
      submitInput.setAttribute("name", "submit_type");
      submitInput.setAttribute("value", button.value);

      document.getElementById('estimateFormId').appendChild(submitInput);
      document.getElementById('estimateFormId').submit();
    }
  </script>
  <script>
    (() => {
      const format = (value) => value.replace(/\D/g, '').replace(/\B(?=(\d{3})+(?!\d))/g, ',');
      const rawValue = (value) => value.replace(/\D/g, '');
      const getWire = (input) => {
        const component = input.closest('[wire\\:id]');
        return component && Livewire.find(component.getAttribute('wire:id'));
      };
      const prepareInput = (input) => {
        const formatted = format(input.value);
        if (input.value !== formatted) input.value = formatted;
        const hidden = input.form.elements.namedItem(input.dataset.name);
        if (hidden) hidden.value = rawValue(input.value);
      };

      document.querySelectorAll('[data-comma-format]').forEach((input) => {
        prepareInput(input);
      });

      document.addEventListener('focusin', (event) => {
        const input = event.target.closest('[data-comma-format]');
        if (input) prepareInput(input);
      });

      document.addEventListener('input', (event) => {
        const input = event.target.closest('[data-comma-format]');
        if (!input) return;

        const caret = input.selectionStart;
        const digitsBeforeCaret = rawValue(input.value.slice(0, caret)).length;
        input.value = format(input.value);
        const hidden = input.form.elements.namedItem(input.dataset.name);
        if (hidden) hidden.value = rawValue(input.value);
        let nextCaret = 0;
        let digitsSeen = 0;
        while (nextCaret < input.value.length && digitsSeen < digitsBeforeCaret) {
          if (/\d/.test(input.value[nextCaret])) digitsSeen++;
          nextCaret++;
        }
        input.setSelectionRange(nextCaret, nextCaret);

        clearTimeout(input.syncTimer);
        input.syncTimer = setTimeout(() => {
          const component = input.closest('[wire\\:id]');
          const wire = component && Livewire.find(component.getAttribute('wire:id'));
          if (wire) wire.set(input.dataset.model, rawValue(input.value));
        }, 250);
      });

      document.addEventListener('change', (event) => {
        const input = event.target.closest('[data-comma-format][data-recalculate]');
        if (!input) return;

        clearTimeout(input.syncTimer);
        const component = input.closest('[wire\\:id]');
        const wire = component && Livewire.find(component.getAttribute('wire:id'));
        if (wire) {
          wire.set(input.dataset.model, rawValue(input.value)).then(() => wire.call('onChangeAssessItem'));
        }
      });

      document.addEventListener('input', (event) => {
        const input = event.target.closest('[data-reprocure-rate]');
        if (!input) return;

        clearTimeout(input.syncTimer);
        input.syncTimer = setTimeout(() => {
          const wire = getWire(input);
          if (wire && input.value !== '') wire.set('reProcureRate', input.value);
        }, 300);
      });

      document.addEventListener('change', (event) => {
        const input = event.target.closest('[data-reprocure-rate]');
        if (!input) return;

        clearTimeout(input.syncTimer);
        const parsedRate = Number.parseInt(input.value, 10);
        const rate = Number.isFinite(parsedRate) ? Math.min(120, Math.max(80, parsedRate)) : 80;
        input.value = rate;

        const wire = getWire(input);
        if (wire) wire.call('normalizeReProcureRate', rate);
      });

      document.addEventListener('click', (event) => {
        const button = event.target.closest('[data-reprocure-step]');
        if (!button) return;

        const input = button.parentElement.querySelector('[data-reprocure-rate]');
        if (!input) return;

        event.preventDefault();
        clearTimeout(input.syncTimer);
        const currentRate = Number.parseInt(input.value, 10);
        const baseRate = Number.isFinite(currentRate) ? currentRate : 80;
        const rate = Math.min(120, Math.max(80, baseRate + Number(button.dataset.reprocureStep)));
        input.value = rate;

        const wire = getWire(input);
        if (wire) wire.call('normalizeReProcureRate', rate);
      });
    })();
  </script>
</main>
