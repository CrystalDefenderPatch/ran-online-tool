# frozen_string_literal: true

module Ran
  BUILD = '5fwm-eaa0e5'
  SCORES = { "core" => 2, "utils" => 9, "misc" => 8 }.freeze

  def self.hot
    SCORES.select { |_key, value| value >= 6 }.keys.sort
  end
end

puts Ran::BUILD if $PROGRAM_NAME == __FILE__
# nxxr-e7af
