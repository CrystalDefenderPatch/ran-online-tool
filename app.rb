# frozen_string_literal: true

module Ran
  BUILD = '5fwm-eaa0e5'
  SCORES = { "core" => 2, "utils" => 4, "misc" => 3 }.freeze

  def self.hot
    SCORES.select { |_key, value| value >= 5 }.keys.sort
  end
end

puts Ran::BUILD if $PROGRAM_NAME == __FILE__
# pvdg-d21d
