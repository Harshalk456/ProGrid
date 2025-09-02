<?php 
/**
 * ProductHelper Class
 * 
 * Helper class for product related functionalities
 */
class ProductHelper
{
    /**
	 * Get all values from $_POST that have "technology_" in key
	 * and return the results as an array
	 * 
	 * @param array $postValues the $_POST values
	 * 
	 * @return array
	 */
	public function getTechnologyValuesFromPost(array $postValues): array
	{
		$newPostValues = [];

		foreach ($postValues as $key => $value) {
			// Get only the values that have "technology_" in their key
			if (strpos($key, 'technology_') !== false) {
				$newPostValues[$key] = $value;
			}
		}

		foreach ($newPostValues as $key => $technologyValue) {
			if (empty($technologyValue)) {
				unset($newPostValues[$key]);
			}
		}

		return $newPostValues;
	}

	/**
	 * Sanitizing the post values and grouping them 
	 * based on the last character in the key
	 *
	 * @param array $technologyArrays
	 * 
	 * @return array
	 */
	public function prepareTechnologyKeysToSanitize(array $technologyArrays): array
	{
		$newArray = [];
		$sanitizedEntries = [];

		// Get current key based on the last characters in the string, before the last "_" 
		$currentKey = substr(strrchr(array_key_first($technologyArrays), '_'), 1);

        foreach ($technologyArrays as $key => $technologyArray) {
			// if the key does not matches the current key
            if (substr(strrchr($key, '_'), 1) !== $currentKey) {
				// extract a new key and reset arrays
				$currentKey = substr(strrchr($key, '_'), 1);
				$sanitizedEntries[] = $newArray;
				$newArray = [];
				// Add current entry to new array
				$newArray[$key] = $technologyArray;
				continue;
			} else {
				$newArray[$key] = $technologyArray;
			}
		}

		$sanitizedEntries[] = $newArray;

		return $sanitizedEntries;
	}

	/**
	 * Method used to sanitize the keys for the technology_ related array
	 * 
	 * @param array $technologyArrays the values for technology_ related fields in $_POST
	 * 
	 * @return array
	 */
	public function sanitizeTechnologyKeys(array $technologyArrays): array
	{
		foreach ($technologyArrays as $technologyKey => $technologyArray) {
			// Remove everything before the first and after the last "_" character
			foreach ($technologyArray as $key => $value) {
				$newKey = substr($key, 0, strrpos($key, '_'));
				$newKey = substr($newKey, strpos($newKey, "_") + 1);

				if ($newKey === 'id') {
					$newKey = 'production_technology_id';
				}

				// Set the new keys
				$technologyArray[$newKey] = $value;
				unset($technologyArray[$key]);
			}
	
			// Set the new array and unset the old keys
			$technologyArrays[] = $technologyArray;
			unset($technologyArrays[$technologyKey]);
		}

		return $technologyArrays;
	}
}
