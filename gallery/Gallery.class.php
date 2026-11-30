<?php
/**
 * @copyright   &copy; 2005-2026 PHPBoost
 * @license     https://www.gnu.org/licenses/gpl-3.0.html GNU/GPL-3.0
 * @author      Regis VIARRE <crowkait@phpboost.com>
 * @version     PHPBoost 6.1 - last update: 2026 11 30
 * @since       PHPBoost 1.2 - 2005 08 16
 * @author      Julien BRISWALTER <j1.seth@phpboost.com>
 * @author      Arnaud GENET <elenwii@phpboost.com>
 * @author      mipel <mipel@phpboost.com>
 * @author      Sebastien LARTIGUE <babsolune@phpboost.com>
*/

class Gallery
{
	private string $error = ''; //Error handling.

	//Constructor
	public function __construct()
	{
	}

	//Resizing
	public function Resize_pics(string $path, int $width_max = 0, int $height_max = 0): void
	{
		$lang = LangLoader::get_all_langs('gallery');
		$thumbnail = false;

		if (file_exists($path))
		{
			list($width_s, $height_s, $weight, $ext) = $this->Arg_pics($path);
			//Calculate dimensions while preserving proportions.
			list($width, $height) = $this->get_resize_properties($width_s, $height_s, $width_max, $height_max);

			$source = false;
			switch ($ext) //Create the image according to its extension.
			{
				case 'jpg':
				case 'jpeg':
					$source = @imagecreatefromjpeg($path);
					break;
				case 'gif':
					$source = @imagecreatefromgif ($path);
					break;
				case 'png':
					$source = @imagecreatefrompng($path);
					break;
				case 'webp':
					$source = @imagecreatefromwebp($path);
					break;
				default:
					$this->error = 'e_unsupported_format';
					$source = false;
			}

			if (!$source)
			{
				$path_mini = str_replace('pics', 'pics/thumbnails', $path);
				$this->_create_pics_error($path_mini, $width, $height);
				$this->error = 'e_unabled_create_pics';
			}
			else
			{
				//Prepare the resized image.
				if (!function_exists('imagecreatetruecolor'))
				{
					$thumbnail = @imagecreate($width, $height);
					if ($thumbnail === false)
                    {
						$this->error = 'e_unabled_create_pics';
                    }
				}
				else
				{
					$thumbnail = @imagecreatetruecolor($width, $height);
					if ($thumbnail === false)
                    {
						$this->error = 'e_unabled_create_pics';
                    }
				}

				if ($thumbnail !== false)
				{
					// Make the background transparent
					imagecolortransparent($thumbnail, imagecolorallocate($thumbnail, 0, 0, 0));
					imagealphablending($thumbnail, false);
					imagesavealpha($thumbnail, true);

					//Resize the image.
					if (!function_exists('imagecopyresampled'))
					{
						if (@imagecopyresized($thumbnail, $source, 0, 0, 0, 0, $width, $height, $width_s, $height_s) === false)
                        {
							$this->error = 'e_error_resize';
                        }
					}
					else
					{
						if (@imagecopyresampled($thumbnail, $source, 0, 0, 0, 0, $width, $height, $width_s, $height_s) === false)
                        {
							$this->error = 'e_error_resize';
                        }
					}
				}
			}

			//Create the image.
			if (empty($this->error))
            {
				$this->create_pics($thumbnail, $source, $path, $ext);
            }
		}
		else
		{
			$path_mini = str_replace('pics', 'pics/thumbnails', $path);
			$this->_create_pics_error($path_mini, $width_max, $height_max);
			$this->error = 'e_unabled_create_pics';
		}
	}

	//Create the image.
	public function Create_pics(GdImage $thumbnail, GdImage $source, string $path, string $ext): void
	{
		// Make the background transparent
		imagecolortransparent($source, imagecolorallocate($source, 0, 0, 0));
		imagealphablending($source, false); // turn off the alpha blending to keep the alpha channel
		imagesavealpha($source, true);

		$path_mini = str_replace('pics', 'pics/thumbnails', $path);
		if (function_exists('imagegif') && $ext === 'gif')
        {
			imagegif ($thumbnail, $path_mini);
        }
		elseif (function_exists('imagejpeg') && ($ext === 'jpg' || $ext === 'jpeg'))
        {
			imagejpeg($thumbnail, $path_mini, GalleryConfig::load()->get_quality());
        }
		elseif (function_exists('imagepng')  && $ext === 'png')
        {
			imagepng($thumbnail, $path_mini);
        }
		elseif (function_exists('imagewebp')  && $ext === 'webp')
        {
			imagewebp($thumbnail, $path_mini);
        }
		else
        {
			$this->error = 'e_no_graphic_support';
        }

		switch ($ext) //Create the image according to its extension.
		{
			case 'jpg':
			case 'jpeg':
				@imagejpeg($source, $path);
				break;
			case 'gif':
				@imagegif ($source, $path);
				break;
			case 'png':
				@imagepng($source, $path);
				break;
			case 'webp':
				@imagewebp($source, $path);
				break;
			default:
				$this->error = 'e_no_graphic_support';
		}
	}

	//Overlay the logo (transparency is possible for JPEG images).
	public function Incrust_pics(string $path): void
	{
		$config = GalleryConfig::load();

		if ($config->is_logo_enabled() && is_file($config->get_logo())) //Overlay the logo.
		{
			list($width_s, $height_s, $weight_s, $ext_s) = $this->Arg_pics($config->get_logo());
			list($width, $height, $weight, $ext) = $this->Arg_pics($path);

			if ($width_s <= $width && $height_s <= $height)
			{
				switch ($ext_s) //Create the image according to its extension.
				{
					case 'jpg':
					case 'jpeg':
						$source = @imagecreatefromjpeg($config->get_logo());
						break;
					case 'gif':
						$source = @imagecreatefromgif ($config->get_logo());
						break;
					case 'png':
						$source = @imagecreatefrompng($config->get_logo());
						break;
					case 'webp':
						$source = @imagecreatefromwebp($config->get_logo());
						break;
					default:
						$this->error = 'e_unsupported_format';
						$source = false;
				}

				if (!$source)
				{
					$path_mini = str_replace('pics', 'pics/thumbnails', $path);
					list($width_mini, $height_mini, $weight_mini, $ext_mini) = $this->Arg_pics($path_mini);
					$this->_create_pics_error($path_mini, $width_mini, $height_mini);
					$this->error = 'e_unabled_create_pics';
				}
				else
				{
					$destination = false;
					switch ($ext) //Create the image according to its extension.
					{
						case 'jpg':
						case 'jpeg':
							$destination = @imagecreatefromjpeg($path);
							break;
						case 'gif':
							$destination = @imagecreatefromgif ($path);
							break;
						case 'png':
							$destination = @imagecreatefrompng($path);
							break;
						case 'webp':
							$destination = @imagecreatefromwebp($path);
							break;
						default:
							$this->error = 'e_unsupported_format';
					}

					if ($destination === false)
					{
						$this->error = 'e_unabled_create_pics';
					}
					else
					{
						// Place the logo in the bottom-right corner by calculating its coordinates on the image.
						$destination_x = $width - $width_s - $config->get_logo_horizontal_distance();
						$destination_y =  $height - $height_s - $config->get_logo_vertical_distance();

						// Create a new image.
						$image_with_logo = imagecreatetruecolor($width, $height);

						//Save transparency information.
						imagesavealpha($image_with_logo, true);

						//Create a transparent background.
						$trans_background = imagecolorallocatealpha($image_with_logo, 0, 0, 0, 127);

						//Add the background to the final image.
						imagefill($image_with_logo, 0, 0, $trans_background);

						//Add the source image to the final image.
						imagecopy($image_with_logo, $destination, 0, 0, 0, 0, $width, $height);

						//Add the logo to the final image.
						//For PNG, WebP, or GIF logos, transparency is handled by the logo itself; otherwise, it follows the module configuration.
						if ($ext_s == 'png' || $ext_s == 'gif' || $ext_s == 'webp')
						{
							if (@imagecopy($image_with_logo, $source, $destination_x, $destination_y, 0, 0, $width_s, $height_s) === false)
                            {
								$this->error = 'e_unabled_incrust_logo';
                            }
						}
						else
						{
							if (@imagecopymerge($image_with_logo, $source, $destination_x, $destination_y, 0, 0, $width_s, $height_s, (100 - $config->get_logo_transparency())) === false)
                            {
								$this->error = 'e_unabled_incrust_logo';
                            }
						}

						switch ($ext) //Create the image according to its extension.
						{
							case 'jpg':
							case 'jpeg':
								imagejpeg($image_with_logo);
								break;
							case 'gif':
								imagegif ($image_with_logo);
								break;
							case 'png':
								imagepng($image_with_logo);
								break;
							case 'webp':
								imagewebp($image_with_logo);
								break;
							default:
								$this->error = 'e_unabled_create_pics';
						}

					}
				}
			}
			else
            {
				readfile($path); //Display the image as is.
            }
		}
		else
        {
			readfile($path); //Display the image as is.
        }
	}

	//Insert the image into the database.
	public function Add_pics(int $id_category, string $name, string $path, int $user_id): int
	{
		list($width, $height, $weight, $ext) = $this->Arg_pics('pics/' . $path);
		$result = PersistenceContext::get_querier()->insert(GallerySetup::$gallery_table, ['id_category' => $id_category, 'name' => $name, 'path' => $path, 'width' => $width, 'height' => $height, 'weight' => $weight, 'user_id' => $user_id, 'aprob' => 1, 'views' => 0, 'timestamp' => time()]);
		HooksService::execute_hook_action('add', 'gallery', ['id' => $result->get_last_inserted_id(), 'title' => ($name ? $name : $path), 'url' => Url::to_rel('/gallery/gallery' . url('.php?cat=' . $id_category . '&amp;id=' . $result->get_last_inserted_id(), '-' . $id_category . '-' . $result->get_last_inserted_id() . '.php'))]);
		return $result->get_last_inserted_id();
	}

	//Delete an image.
	public function Del_pics(int $id_pics): void
	{
		try
        {
			$info_pics = PersistenceContext::get_querier()->select_single_row(GallerySetup::$gallery_table, ['name', 'path', 'id_category', 'aprob'], "WHERE id = :id", ['id' => $id_pics]);
		}
        catch (RowNotFoundException $e)
        {
			$error_controller = PHPBoostErrors::unexisting_element();
			DispatchManager::redirect($error_controller);
		}

		if (!empty($info_pics['path']))
		{
			PersistenceContext::get_querier()->delete(PREFIX . 'gallery', 'WHERE id=:id', ['id' => $id_pics]);

			//Delete the files from disk.
			$file = new File(ModulesManager::get_module_path('gallery') . '/pics/' . $info_pics['path']);
			$file->delete();

			$file = new File(ModulesManager::get_module_path('gallery') . '/pics/thumbnails/' . $info_pics['path']);
			$file->delete();

			NotationService::delete_notes_id_in_module('gallery', $id_pics);

			CommentsService::delete_comments_topic_module('gallery', $id_pics);
			HooksService::execute_hook_action('delete', 'gallery', ['id' => $id_pics, 'title' => ($info_pics['name'] ? $info_pics['name'] : $info_pics['path'])]);
		}
	}

	//Rename an image.
	public function Rename_pics(int $id_pics, string $name, string $previous_name): string
	{
		PersistenceContext::get_querier()->update(GallerySetup::$gallery_table, ['name' => $name], 'WHERE id = :id', ['id' => $id_pics]);
		return stripslashes((TextHelper::strlen(TextHelper::html_entity_decode($name)) > 22) ? TextHelper::htmlspecialchars(TextHelper::substr(TextHelper::html_entity_decode($name), 0, 22)) . PATH_TO_ROOT . '.' : $name);
	}

	//Approve an image.
	public function Aprob_pics(int $id_pics): bool
	{
		try
        {
			$aprob = PersistenceContext::get_querier()->get_column_value(GallerySetup::$gallery_table, 'aprob', "WHERE id = :id", ['id' => $id_pics]);
		}
        catch (RowNotFoundException $e)
        {
			$error_controller = PHPBoostErrors::unexisting_element();
			DispatchManager::redirect($error_controller);
		}

		if ($aprob)
		{
			PersistenceContext::get_querier()->update(GallerySetup::$gallery_table, ['aprob' => 0], 'WHERE id = :id', ['id' => $id_pics]);
		}
		else
		{
			PersistenceContext::get_querier()->update(GallerySetup::$gallery_table, ['aprob' => 1], 'WHERE id = :id', ['id' => $id_pics]);
		}

		return $aprob;
	}

	//Move an image.
	public function Move_pics(int $id_pics, int $id_move): void
	{
		PersistenceContext::get_querier()->update(GallerySetup::$gallery_table, ['id_category' => $id_move], 'WHERE id = :id', ['id' => $id_pics]);
	}

	//Check whether the member can upload an image.
	public function Auth_upload_pics(int $user_id, int $level): bool
	{
		$config = GalleryConfig::load();

		switch ($level)
		{
			case 2:
                $pics_quota = 10000;
                break;
			case 1:
                $pics_quota = $config->get_moderator_max_pics_number();
                break;
			default:
                $pics_quota = $config->get_member_max_pics_number();
		}

		if ($this->get_nbr_upload_pics($user_id) >= $pics_quota)
        {
			return false;
        }

		return true;
	}

	//Image arguments: height, width, and extension.
	public function Arg_pics(string $path): ?array
	{
		$lang = LangLoader::get_all_langs('gallery');

		//Check that the GD library is loaded.
		if (!@extension_loaded('gd'))
		{
			$controller = new UserErrorController($lang['warning.error'], $lang['e_no_gd'], UserErrorController::FATAL);
            DispatchManager::redirect($controller);
		}

		if (function_exists('getimagesize'))
		{
			list($width, $height, $type) = @getimagesize($path);
			$weight = @filesize($path);
			$weight = !empty($weight) ? $weight : 0;

			//Prepare the values used to determine the image type.
			$array_type = [ 1 => 'gif', 2 => 'jpg', 3 => 'png', 4 => 'jpeg', 18 => 'webp'];
			if (isset($array_type[$type]))
            {
				return [$width, $height, $weight, $array_type[$type]];
            }
			else
            {
				$this->error = 'e_unsupported_format';
            }
		}
		else
		{
			$controller = new UserErrorController($lang['warning.error'], $lang['e_no_getimagesize'], UserErrorController::FATAL);
			DispatchManager::redirect($controller);
		}
        return null;
	}

	//Count the number of images uploaded by a member.
	public function get_nbr_upload_pics(int $user_id): int
	{
		return PersistenceContext::get_querier()->count(GallerySetup::$gallery_table, 'WHERE user_id=:user_id', ['user_id' => $user_id]);
	}

	//Calculate dimensions while preserving proportions.
	public function get_resize_properties(int $width_s, int $height_s, int $width_max = 0, int $height_max = 0): array
	{
		$config = GalleryConfig::load();

		$width_max = ($width_max == 0) ? $config->get_mini_max_width() : $width_max;
		$height_max = ($height_max == 0) ? $config->get_mini_max_height() : $height_max;
		if ($width_s > $width_max || $height_s > $height_max)
		{
			if ($width_s > $height_s)
			{
				$ratio = $width_s / $height_s;
				$width = $width_max;
				$height = ceil($width / $ratio);
			}
			else
			{
				$ratio = $height_s / $width_s;
				$height = $height_max;
				$width = ceil($height / $ratio);
			}
		}
		else
		{
			$width = $width_s;
			$height = $height_s;
		}

		return [$width, $height];
	}

	//Header image.
	public function Send_header(string $ext): void
	{
		$lang = LangLoader::get_all_langs('gallery');

		switch ($ext)
		{
			case 'png':
				header('Content-type: image/png');
				break;
			case 'webp':
				header('Content-type: image/webp');
				break;
			case 'gif':
				header('Content-type: image/gif');
				break;
			case 'jpg':
			case 'jpeg':
				header('Content-type: image/jpeg');
				break;
			default:
				$this->error = $lang['e_unable_display_pics'];
		}
	}

	//Clear thumbnails from the server and database; they will be regenerated when displayed.
	public function Clear_cache(): void
	{
		//Retrieve the theme folders contained in the images/smiley directory.
		$thumb_folder_path = new Folder('./pics/thumbnails/');
		foreach ($thumb_folder_path->get_files('`\.(png|webp|jpg|jpeg|bmp|gif)$`iu') as $thumbs)
        {
			$this->delete_file('./pics/thumbnails/' . $thumbs->get_name());
        }
	}

	//Delete an image.
	public function delete_file(string $path): bool
	{
		if (function_exists('unlink'))
        {
			return @unlink($path); //Delete the file.
        }
		else
        { //The function is disabled.
			$this->error = 'e_delete_thumbnails';
			return false;
		}
	}

	//Create the error image.
	private function _create_pics_error(string $path, int $width, int $height): void
	{
		$lang = LangLoader::get_all_langs('gallery');
		$config = GalleryConfig::load();

		$width = ($width == 0) ? $config->get_mini_max_width() : $width;
		$height = ($height == 0) ? $config->get_mini_max_height() : $height;

		$font = PATH_TO_ROOT . '/kernel/data/fonts/impact.ttf';
		$font_size = 12;

		$thumbnail = @imagecreate($width, $height);
		if ($thumbnail === false)
        {
			$this->error = 'e_unabled_create_pics';
        }
		$background = @imagecolorallocate($thumbnail, 255, 255, 255);
		$text_color = @imagecolorallocate($thumbnail, 0, 0, 0);

		//Center the text.
		$array_size_ttf = imagettfbbox($font_size, 0, $font, $lang['e_error_img']);
		$text_width = abs($array_size_ttf[2] - $array_size_ttf[0]);
		$text_height = abs($array_size_ttf[7] - $array_size_ttf[1]);
		$text_x = ($width/2) - ($text_width/2);
		$text_y = ($height/2) + ($text_height/2);

		//Write the code.
		imagettftext($thumbnail, (float)$font_size, (float)0, (int)$text_x, (int)$text_y, (int)$text_color, $font, $lang['e_error_img']);
		@imagejpeg($thumbnail, $path, 75);
	}

	public function get_error() { return $this->error; }
}
?>
